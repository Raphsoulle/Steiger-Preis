import os
import shutil
from pathlib import Path
from tkinter import Tk, Button, Canvas, Label
from PIL import Image, ImageTk

# Dossiers (à côté de ce script, ignorés par Git)
dataset_folder = Path(__file__).resolve().parent / "dataset"
input_folder = dataset_folder / "to_crop"
output_folder = dataset_folder / "cropped"
processed_folder = dataset_folder / "processed"

input_folder.mkdir(parents=True, exist_ok=True)

# Initialiser les variables
cropping = False
start_x, start_y = 0, 0
rect = None
current_image_path = None
selection_validee = False
last_image_cropped_name = ""

def select_area(event):
    global start_x, start_y, cropping, selection_validee
    cropping = True
    selection_validee = False
    start_x, start_y = event.x, event.y

def crop_area(event):
    global cropping, rect
    if cropping:
        if rect:
            canvas.delete(rect)
        rect = canvas.create_rectangle(start_x, start_y, event.x, event.y, outline="red")

def release_area(event):
    global cropping
    cropping = False

def validate_selection(event=None):
    global current_image_path, start_x, start_y, rect, selection_validee
    if not selection_validee and rect:
        x0, y0, x1, y1 = canvas.coords(rect)

        # S'assurer que les coordonnées ne dépassent pas les bords de l'image
        x0 = max(0, x0)
        y0 = max(0, y0)
        x1 = min(current_image.width, x1)
        y1 = min(current_image.height, y1)

        cropped_image = current_image.crop((x0, y0, x1, y1))
        save_cropped_image(cropped_image)
        selection_validee = True
        move_original_image()

def save_cropped_image(image):
    global last_image_cropped_name
    if not os.path.exists(output_folder):
        os.makedirs(output_folder)
    output_path = os.path.join(output_folder, os.path.basename(current_image_path))
    image.save(output_path)
    last_image_cropped_name = os.path.basename(current_image_path)
    label_last_image.config(text=f"Dernière image traitée : {last_image_cropped_name}")
    load_next_image()

def move_original_image():
    if not os.path.exists(processed_folder):
        os.makedirs(processed_folder)
    # Déplace l'image originale uniquement après la validation
    shutil.move(current_image_path, os.path.join(processed_folder, os.path.basename(current_image_path)))

def load_next_image():
    global current_image_path, current_image, rect
    try:
        image_file = os.listdir(input_folder)[0]
        current_image_path = os.path.join(input_folder, image_file)
        img = Image.open(current_image_path)
        current_image = img
        tk_image = ImageTk.PhotoImage(img)
        canvas.create_image(0, 0, anchor="nw", image=tk_image)
        canvas.config(scrollregion=canvas.bbox("all"))  # Ajuster le canevas
        canvas.image = tk_image  # Sauvegarde la référence pour éviter le garbage collection
        if rect:
            canvas.delete(rect)
    except IndexError:
        print("Toutes les images ont été traitées")

# Interface graphique
root = Tk()
root.title("Outil de cropping")

canvas = Canvas(root, width=800, height=600)
canvas.pack()

canvas.bind("<ButtonPress-1>", select_area)
canvas.bind("<B1-Motion>", crop_area)
canvas.bind("<ButtonRelease-1>", release_area)
root.bind("<space>", validate_selection)

# Ajouter un bouton pour valider la sélection
btn_valider = Button(root, text="Valider", command=validate_selection)
btn_valider.pack(side="right")

# Ajouter une étiquette pour afficher la dernière image traitée
label_last_image = Label(root, text="Dernière image traitée : Aucune", anchor="e")
label_last_image.pack(anchor="ne")

load_next_image()

root.mainloop()
