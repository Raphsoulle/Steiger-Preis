from pathlib import Path

from obswebsocket import obsws, requests, exceptions

# Fonction pour lire les paramètres depuis un fichier .txt
def lire_parametres(fichier):
    try:
        with open(fichier, 'r') as f:
            lignes = f.readlines()
            host = lignes[3].strip()
            port = int(lignes[4].strip())
            password = lignes[5].strip()
            scene_name = lignes[6].strip()
            source_name = lignes[7].strip()
            return host, port, password, scene_name, source_name
    except Exception as e:
        print(f"Erreur lors de la lecture des paramètres : {e}")
        return None

# Fichier contenant les paramètres de connexion
fichier_parametres = Path(__file__).resolve().parents[2] / "website" / "data" / "settings.txt"

# Lire les paramètres depuis le fichier .txt
parametres = lire_parametres(fichier_parametres)

if parametres:
    host, port, password, scene_name, source_name = parametres

    # Connexion à OBS
    ws = obsws(host, port, password)

    try:
        ws.connect()
        print("OBS | Connecté à OBS")
    except exceptions.ConnectionFailure as e:
        print(f"OBS | Erreur de connexion à OBS : {e}")
        ws = None  # Si la connexion échoue, ws sera None

    if ws:  # Vérifiez si la connexion a réussi avant d'envoyer des requêtes
        try:
            # Changer la scène actuelle
            ws.call(requests.SetCurrentProgramScene(sceneName=scene_name))
            print(f"OBS | Scène actuelle changée en : {scene_name}")

            # Configurer la source Deezer
            ws.call(requests.CreateSource(
                sourceName=source_name,
                sourceType="VLC",  # Assurez-vous que cela correspond au type correct
                sceneName=scene_name,
                sourceSettings={  # Paramètres nécessaires ici
                    "key": "value"  # Remplacez par les paramètres requis
                }
            ))
            print(f"OBS | Source {source_name} configurée avec succès.")
        except Exception as e:
            print(f"OBS | Erreur lors de la configuration de la source : {e}")
        finally:
            ws.disconnect()  # Déconnectez-vous proprement
    else:
        print("OBS | La connexion à OBS a échoué, aucune requête ne peut être envoyée.")
else:
    print("Erreur : Impossible de charger les paramètres depuis le fichier.")
