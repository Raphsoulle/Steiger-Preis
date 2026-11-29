# Toram AI

Toram AI detects car accidents on live traffic cameras and helps an operator send
emergency services to the scene.

The project was created for the [Steiger Prize for "Artificial Intelligence"](https://steigerki.com),
organized by Prof. Benedikt Schnellbächer with Saarland University, in cooperation with
McGill University.

## How it works

1. **Video**: VLC plays a camera stream or a local video. OBS captures the VLC window and
   exposes it as a virtual webcam.
2. **Vehicle detection**: a modified YOLOv5 detects cars, buses and trucks in each frame and
   checks whether their bounding boxes overlap.
3. **Accident classification**: the cropped area is sent to the Toram classifier
   (TensorFlow/Keras), which estimates whether it shows a real accident.
4. **Operator panel**: the website displays the images so that an operator can mark them as
   *accident* or *safe*.
5. **Emergency route**: the website finds nearby hospitals and computes routes between the
   ambulance station, the accident and the hospital, using live traffic.

## Project structure

```
.
├── index.php                   Redirects to website/
├── website/                    PHP website (operator panel)
│   ├── index.php               Home page
│   ├── camera-selector.php     Camera choice
│   ├── camera.php              Live view, map and accident validation
│   ├── settings.php            Settings page
│   ├── actions/                Scripts called by the pages (launch, save, sort, clear...)
│   ├── config/                 Paths, shared functions and access checks
│   ├── assets/                 CSS, images and sounds
│   ├── data/                   Local settings and current camera (created at runtime, not in Git)
│   └── storage/                Captured images (created at runtime, not in Git)
│       ├── pending/            Waiting for the operator
│       ├── history/            Sorted during the current session
│       └── archive/            Sorted, kept between sessions
└── ai/
    ├── yolov5/                 Modified YOLOv5 (see its README)
    ├── accident_classifier/    Toram classifier weights (not in Git)
    └── tools/
        ├── crop_dataset.py     Small GUI used to crop dataset images
        └── obs_controller.py   Optional OBS WebSocket script (configured with OBS_* variables)
```

## Requirements

- Windows (the website launches programs through `cmd`, `start` and PowerShell)
- [XAMPP](https://www.apachefriends.org/) with Apache and PHP 8
- Python 3.11 or 3.12, plus optionally CUDA for GPU acceleration
- [VLC](https://www.videolan.org/) and [OBS Studio](https://obsproject.com/)
- A free [TomTom API key](https://developer.tomtom.com/)

## Installation

1. Put this repository in the `htdocs` folder of XAMPP, for example `htdocs/toram`.
2. Install the Python dependencies:

   ```
   pip install -r ai/yolov5/requirements.txt
   ```

   The optional tools need `pip install -r ai/tools/requirements.txt`.
3. Add the model weights, which are too large for Git:

   | File | Location |
   | --- | --- |
   | `cartestv52.h5` (Toram classifier) | `ai/accident_classifier/` |
   | `yolov5s.pt` | `ai/yolov5/` (downloaded automatically when missing) |

4. Start Apache and open `http://localhost/toram/`.
5. Open the settings page and fill in every field. All settings are empty by default:

   | Setting | Description |
   | --- | --- |
   | Hospital search radius | Radius in kilometers |
   | Itinerary color | Hexadecimal color of the route |
   | Webcam source number | Index of the OBS virtual camera |
   | Python Path | Path to `python.exe` |
   | VLC Path | Path to `vlc.exe` |
   | OBS Path | Path to OBS or to its shortcut |
   | YoloV5 Folder Path | Path to the `ai/yolov5` folder of this repository |
   | TomTom API Key | Your own API key |

## Usage

1. Choose a camera, or enter your own camera or local video.
2. Launch OBS, then VLC, and set the OBS virtual camera on the VLC window.
3. Click **Launch AI** and wait for detections.

If the settings or the camera do not update, clear the cache of your browser.

## Known issues

- **False positives**: the classifier can report ordinary traffic as an accident with a high
  confidence. An operator must always confirm the detections.
- **Color order to verify**: `detect.py` gives BGR images (OpenCV) to the classifier. If it was
  trained with RGB images, they should be converted. This must be measured with the dataset.
- **Model version to verify**: `detect.py` originally loaded `cartestv41.h5`; the available model
  is `cartestv52.h5`. Its 0.90 threshold has not been measured again.
- **Cameras**: the listed cameras are public third-party streams that may go offline, and VLC
  cannot always open YouTube links.
- **Disk usage**: every overlap is saved in `ai/yolov5/runs/detect`. Use **Clear cache** on the
  settings page regularly.
- **Single user**: settings, camera and route are shared by every open page.

## Security

Run this project **on your own machine only**: do not expose it to the Internet.

- The website can launch programs and has no user accounts. Apache (`website/.htaccess`) and the
  scripts in `website/actions/` only accept requests from this computer, and the scripts refuse
  requests coming from other websites.
- `website/data/settings.txt` contains your TomTom API key and is read by the browser.
  It is ignored by Git: never commit it.
- YOLOv5 `.pt` files can execute code when loaded: only use weights that you trust.

## Team

Nicolas François, Raphaël Olexa and Franck Staudt, supervised by Georgiy Danylenko.

## License

`ai/yolov5` is based on [Ultralytics YOLOv5](https://github.com/ultralytics/yolov5) and
distributed under the [AGPL-3.0 license](ai/yolov5/LICENSE).

## Credits

YOLOv5, VLC, OBS Studio, OpenStreetMap, Overpass API, Leaflet, TomTom and NVIDIA CUDA.
