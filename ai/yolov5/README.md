# YOLOv5 (modified)

This folder is a modified copy of [Ultralytics YOLOv5](https://github.com/ultralytics/yolov5),
based on commit `f7322921acec565c1296a47305db6de3b5a593f7` (September 12, 2024).
It is distributed under the [AGPL-3.0 license](LICENSE).

## Changes made for Toram

- `detect.py`: vehicle collision check based on overlapping bounding boxes, call to the
  Toram accident classifier, saving of the detected frames, different default options.
- `utils/dataloaders.py`: on Windows, local webcams are opened through DirectShow, with a
  forced resolution (`WEBCAM_WIDTH` and `WEBCAM_HEIGHT`).
- `requirements.txt`: TensorFlow, used by the accident classifier; setuptools kept below 81.
- `torch.load` calls and `utils/metrics.py`: compatibility with PyTorch 2.6+ and NumPy 2.4+.
- `utils/plots.py`: whitespace only.
- Upstream Git/GitHub files, documentation and the sample image `zidane.jpg` were removed.
