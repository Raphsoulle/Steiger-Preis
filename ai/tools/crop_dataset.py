"""Small GUI to crop dataset images: draw a rectangle, then press space or click on "Validate"."""

import shutil
from pathlib import Path
from tkinter import Button, Canvas, Label, Tk

from PIL import Image, ImageTk

# Folders, next to this script and ignored by Git
DATASET = Path(__file__).resolve().parent / "dataset"
INPUT_FOLDER = DATASET / "to_crop"
OUTPUT_FOLDER = DATASET / "cropped"
PROCESSED_FOLDER = DATASET / "processed"
EXTENSIONS = {".jpg", ".jpeg", ".png", ".bmp", ".webp"}
MAX_SIZE = (1200, 800)  # larger images are only scaled down on screen


class CropTool:
    def __init__(self, root):
        self.image = self.path = self.rect = None
        self.scale = 1.0
        self.start = (0, 0)

        self.status = Label(root, text="", anchor="e")
        self.status.pack(anchor="ne")
        self.canvas = Canvas(root, width=MAX_SIZE[0], height=MAX_SIZE[1])
        self.canvas.pack()
        Button(root, text="Validate", command=self.validate).pack(side="right")

        self.canvas.bind("<ButtonPress-1>", self.begin)
        self.canvas.bind("<B1-Motion>", self.draw)
        root.bind("<space>", self.validate)
        self.load_next()

    def begin(self, event):
        self.start = (event.x, event.y)
        self.canvas.delete("selection")
        self.rect = None

    def draw(self, event):
        self.canvas.delete("selection")
        self.rect = self.canvas.create_rectangle(*self.start, event.x, event.y, outline="red", tags="selection")

    def load_next(self):
        self.canvas.delete("all")
        self.image = self.path = self.rect = None
        images = sorted(p for p in INPUT_FOLDER.iterdir() if p.suffix.lower() in EXTENSIONS)
        if not images:
            self.status.config(text=f"No image left in {INPUT_FOLDER}")
            return
        self.path = images[0]
        with Image.open(self.path) as image:  # closed at once: Windows cannot move an open file
            self.image = image.copy()
        preview = self.image.copy()
        preview.thumbnail(MAX_SIZE)
        self.scale = self.image.width / preview.width
        self.photo = ImageTk.PhotoImage(preview)  # reference kept to avoid garbage collection
        self.canvas.create_image(0, 0, anchor="nw", image=self.photo)
        self.status.config(text=f"{self.path.name} ({len(images)} left)")

    def validate(self, event=None):
        if not self.image or not self.rect:
            return
        x0, y0, x1, y1 = (round(value * self.scale) for value in self.canvas.coords(self.rect))
        box = (max(0, x0), max(0, y0), min(self.image.width, x1), min(self.image.height, y1))
        if box[0] >= box[2] or box[1] >= box[3]:
            return
        self.image.crop(box).save(OUTPUT_FOLDER / self.path.name)
        shutil.move(self.path, PROCESSED_FOLDER / self.path.name)
        self.load_next()


if __name__ == "__main__":
    for folder in (INPUT_FOLDER, OUTPUT_FOLDER, PROCESSED_FOLDER):
        folder.mkdir(parents=True, exist_ok=True)
    window = Tk()
    window.title("Crop tool")
    CropTool(window)
    window.mainloop()
