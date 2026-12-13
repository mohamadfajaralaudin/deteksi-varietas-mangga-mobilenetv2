import sys
import os
import cv2
import json
import numpy as np
from PIL import Image, ImageEnhance
import tensorflow as tf

# ======================================================
# KONFIGURASI
# ======================================================
MODEL_PATH = "mobilenetv2_mangga_skripsi.h5"

IMG_SIZE   = 224

CLASS_NAMES = ["APEL", "GADUNG", "MANALAGI", "OTHER", "PODANG"]

MIN_AREA = 3000

OUT_DIR = "uploads/annotated"
os.makedirs(OUT_DIR, exist_ok=True)

# ======================================================
# LOAD MODEL (GLOBAL)
# ======================================================
print("[INFO] Loading model...", file=sys.stderr)
model = tf.keras.models.load_model(MODEL_PATH)
print("[INFO] Model loaded.", file=sys.stderr)


# ======================================================
# Mengubah gambar hasil cropping menjadi format yang siap masuk ke model.
# ======================================================
def preprocess_pil(image: Image.Image) -> np.ndarray:
    image = image.convert("RGB")
    image = image.resize((IMG_SIZE, IMG_SIZE), Image.BILINEAR)
    arr   = np.array(image, dtype=np.uint8)
    arr   = arr.astype(np.float32)
    arr   = np.expand_dims(arr, axis=0)
    return arr


def smart_resize_patch(pil_img: Image.Image) -> Image.Image:
    img_np = np.array(pil_img)
    gray   = cv2.cvtColor(img_np, cv2.COLOR_RGB2GRAY)

    _, thresh = cv2.threshold(gray, 240, 255, cv2.THRESH_BINARY_INV)
    coords    = cv2.findNonZero(thresh)

    if coords is not None:
        x, y, w, h = cv2.boundingRect(coords)
        pad        = int(0.10 * max(w, h))
        h_img, w_img = img_np.shape[:2]
        x1 = max(x - pad, 0)
        y1 = max(y - pad, 0)
        x2 = min(x + w + pad, w_img)
        y2 = min(y + h + pad, h_img)
        pil_img = pil_img.crop((x1, y1, x2, y2))

    canvas = Image.new("RGB", (IMG_SIZE, IMG_SIZE), (255, 255, 255))
    target = int(IMG_SIZE * 0.85)
    pil_img.thumbnail((target, target), Image.LANCZOS)
    offset_x = (IMG_SIZE - pil_img.width)  // 2
    offset_y = (IMG_SIZE - pil_img.height) // 2
    canvas.paste(pil_img, (offset_x, offset_y))

    return canvas


def classify_patch_tta(pil_img: Image.Image):
    pil_resized = smart_resize_patch(pil_img)

    # DEBUG: cek nilai piksel yang dikirim ke model
    arr_check = np.array(pil_resized.convert("RGB").resize((224, 224)), dtype=np.uint8)
    print(f"[DEBUG] Piksel min={arr_check.min()}, max={arr_check.max()}, mean={arr_check.mean():.1f}", file=sys.stderr)

    variants = [
        pil_resized,
        pil_resized.transpose(Image.FLIP_LEFT_RIGHT),
        pil_resized.rotate(15, fillcolor=(255, 255, 255)),
        pil_resized.rotate(-15, fillcolor=(255, 255, 255)),
        ImageEnhance.Brightness(pil_resized).enhance(1.3),
        ImageEnhance.Brightness(pil_resized).enhance(0.7),
        ImageEnhance.Contrast(pil_resized).enhance(1.3),
    ]

    all_probs = []
    for v in variants:
        batch = preprocess_pil(v)
        preds = model.predict(batch, verbose=0)
        all_probs.append(preds[0])

    avg_probs = np.mean(all_probs, axis=0)
    idx       = int(np.argmax(avg_probs))
    conf      = float(avg_probs[idx])

    print(f"[INFO] TTA → {CLASS_NAMES[idx]} ({conf*100:.1f}%)", file=sys.stderr)
    return CLASS_NAMES[idx], conf, avg_probs


def build_foreground_mask(img_bgr: np.ndarray) -> np.ndarray:
    gray = cv2.cvtColor(img_bgr, cv2.COLOR_BGR2GRAY)
    blur = cv2.GaussianBlur(gray, (5, 5), 0)

    _, mask = cv2.threshold(blur, 0, 255, cv2.THRESH_BINARY + cv2.THRESH_OTSU)

    if np.sum(mask == 255) > np.sum(mask == 0):
        mask = cv2.bitwise_not(mask)

    kernel = np.ones((3, 3), np.uint8)
    mask   = cv2.morphologyEx(mask, cv2.MORPH_OPEN, kernel, iterations=1)

    return mask


def detect_and_classify(image_path, min_area: int = MIN_AREA):
    img_bgr = cv2.imread(image_path)
    if img_bgr is None:
        raise ValueError(f"Tidak bisa baca gambar: {image_path}")

    # Resize gambar input ke max 1000px agar tekstur terbaca dengan baik
    h_ori, w_ori = img_bgr.shape[:2]
    if max(h_ori, w_ori) > 1000:
        scale   = 1000 / max(h_ori, w_ori)
        img_bgr = cv2.resize(img_bgr,
                    (int(w_ori * scale), int(h_ori * scale)),
                    interpolation=cv2.INTER_AREA)
        print(f"[INFO] Gambar diresize ke {img_bgr.shape[1]}x{img_bgr.shape[0]}", file=sys.stderr)

    draw_img = img_bgr.copy()
    img_rgb  = cv2.cvtColor(img_bgr, cv2.COLOR_BGR2RGB)

    mask = build_foreground_mask(img_bgr)

    contours, _ = cv2.findContours(
        mask, cv2.RETR_EXTERNAL, cv2.CHAIN_APPROX_SIMPLE
    )

    detections     = []
    class_counters = {}
    total_valid    = sum(1 for c in contours if cv2.contourArea(c) >= min_area)

    for cnt in contours:
        area = cv2.contourArea(cnt)
        if area < min_area:
            continue

        x, y, w, h = cv2.boundingRect(cnt)
        pad = int(0.05 * max(w, h))
        x1  = max(x - pad, 0)
        y1  = max(y - pad, 0)
        x2  = min(x + w + pad, img_rgb.shape[1])
        y2  = min(y + h + pad, img_rgb.shape[0])

        patch_rgb = img_rgb[y1:y2, x1:x2]
        if patch_rgb.size == 0:
            continue

        patch_pil         = Image.fromarray(patch_rgb)
        cls_name, conf, _ = classify_patch_tta(patch_pil)

        display_name = "Bukan Mangga" if cls_name == "OTHER" else f"Mangga {cls_name.title()}"

        class_counters[display_name] = class_counters.get(display_name, 0) + 1
        nomor = class_counters[display_name]

        if total_valid > 1:
            label = f"{display_name} {nomor} ({conf*100:.1f}%)"
        else:
            label = f"{display_name} ({conf*100:.1f}%)"

        detections.append({
            "class":      display_name,
            "confidence": conf,
            "bbox":       [int(x1), int(y1), int(x2), int(y2)],
        })

        cv2.rectangle(draw_img, (x1, y1), (x2, y2), (0, 255, 0), 2)
        cv2.putText(draw_img, label, (x1, max(y1 - 10, 15)),
                    cv2.FONT_HERSHEY_SIMPLEX, 0.5, (0, 255, 0), 2)

    base_name = os.path.splitext(os.path.basename(image_path))[0]
    out_path  = os.path.join(OUT_DIR, base_name + "_out.jpg")
    cv2.imwrite(out_path, draw_img)

    return detections, out_path.replace("\\", "/")



# ======================================================
# WRAPPER CLASS UNTUK SINKRONISASI UML
# ======================================================

class Preprocessing:


    def preprocess(self, image: Image.Image) -> np.ndarray:
        return preprocess_pil(image)

    def resize_patch(self, image: Image.Image) -> Image.Image:
        return smart_resize_patch(image)

    def build_mask(self, img_bgr: np.ndarray) -> np.ndarray:
        return build_foreground_mask(img_bgr)


class ClassificationModel:


    def classify(self, patch_pil: Image.Image):
        return classify_patch_tta(patch_pil)


class DetectionSystem:


    def __init__(self):
        self.preprocessing = Preprocessing()
        self.classification_model = ClassificationModel()

    def detect_and_classify(self, image_path: str):
        return detect_and_classify(image_path)

# ======================================================
# MAIN
# ======================================================
if __name__ == "__main__":
    if len(sys.argv) < 2:
        print(json.dumps({"error": "No image path provided"}))
        sys.exit(1)

    img_path = sys.argv[1]

    try:
        detection_system = DetectionSystem()
        dets, annotated = detection_system.detect_and_classify(img_path)
        result = {
            "count":           len(dets),
            "annotated_image": annotated,
            "detections":      dets,
        }
        print(json.dumps(result))
    except Exception as e:
        print(json.dumps({"error": str(e)}))
        sys.exit(1)