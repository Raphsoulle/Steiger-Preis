"""Switches OBS to a scene and adds a VLC source to it, through OBS WebSocket 5 (OBS 28 or later).

Configuration is read from environment variables, so that the password is never stored in the project:
OBS_PASSWORD (required), OBS_HOST, OBS_PORT, OBS_SCENE and OBS_SOURCE.
"""

import os
import sys

from obswebsocket import exceptions, obsws, requests

HOST = os.environ.get("OBS_HOST", "localhost")
PORT = int(os.environ.get("OBS_PORT", "4455"))
PASSWORD = os.environ.get("OBS_PASSWORD", "")
SCENE = os.environ.get("OBS_SCENE", "Record")
SOURCE = os.environ.get("OBS_SOURCE", "VLC")


def call(ws, request):
    """Sends a request and stops when OBS refuses it."""
    response = ws.call(request)
    if not response.status:
        raise RuntimeError(f"OBS refused {request.name}: {response.datain}")
    return response


def main():
    if not PASSWORD:
        sys.exit("OBS | Set the OBS_PASSWORD environment variable first.")

    ws = obsws(HOST, PORT, PASSWORD)
    try:
        ws.connect()
    except exceptions.ConnectionFailure as e:
        sys.exit(f"OBS | Connection failed: {e}")

    try:
        call(ws, requests.SetCurrentProgramScene(sceneName=SCENE))
        print(f"OBS | Current scene: {SCENE}")

        inputs = call(ws, requests.GetInputList()).datain["inputs"]
        if any(item["inputName"] == SOURCE for item in inputs):
            print(f"OBS | Source {SOURCE} already exists.")
        else:
            call(ws, requests.CreateInput(sceneName=SCENE, inputName=SOURCE, inputKind="vlc_source", inputSettings={}))
            print(f"OBS | Source {SOURCE} created.")
    except (RuntimeError, exceptions.MessageTimeout) as e:
        sys.exit(f"OBS | {e}")
    finally:
        ws.disconnect()


if __name__ == "__main__":
    main()
