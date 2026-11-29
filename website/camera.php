<?php
header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Cache-Control: post-check=0, pre-check=0', FALSE);
header('Pragma: no-cache');
?>

<!DOCTYPE html>
<html data-wf-domain="" data-wf-page="65bd0a5ebe9efefef8fea149" data-wf-site="65bd0a5ebe9efefef8fea13e" lang="en">

<head>
  <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
  <meta http-equiv="Pragma" content="no-cache">
  <meta http-equiv="Expires" content="0">
  <meta charset="utf-8" />
  <title>Toram AI | Steiger Prize for “Artificial Intelligence”</title>
  <meta content="width=device-width, initial-scale=1" name="viewport" />
  <link href="assets/css/style.css" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <style>
    @media (max-width:991px) and (min-width:768px) {
      html.w-mod-js:not(.w-mod-ix) [data-w-id="192edbaa-e67b-5383-34ab-1810613e72bb"] {
        width: 1.5rem;
      }

      html.w-mod-js:not(.w-mod-ix) [data-w-id="9b7c55ba-5832-411d-e91a-33b8a612d4ec"] {
        width: 1rem;
      }
    }

    @media (max-width:767px) and (min-width:480px) {
      html.w-mod-js:not(.w-mod-ix) [data-w-id="192edbaa-e67b-5383-34ab-1810613e72bb"] {
        width: 1.5rem;
      }

      html.w-mod-js:not(.w-mod-ix) [data-w-id="9b7c55ba-5832-411d-e91a-33b8a612d4ec"] {
        width: 1rem;
      }
    }

    @media (max-width:479px) {
      html.w-mod-js:not(.w-mod-ix) [data-w-id="192edbaa-e67b-5383-34ab-1810613e72bb"] {
        width: 1.5rem;
      }

      html.w-mod-js:not(.w-mod-ix) [data-w-id="9b7c55ba-5832-411d-e91a-33b8a612d4ec"] {
        width: 1rem;
      }
    }

    ::-webkit-scrollbar {
      width: 12px;
    }

    ::-webkit-scrollbar-thumb {
      background-color: #24292f;
      border-radius: 1px;
    }

    ::-webkit-scrollbar-track {
      background-color: #0b0f14;
    }

    body {
      scrollbar-color: #24292f #0a0d11;
    }

    .locales-wrapper {
        display: inline-block;
    }

    .language-dropdown {
        text-decoration: none;
    }

    .language-icon img {
        width: 120px;
        height: 20px;
        transition: transform 0.5s ease-in-out;
    }

    .language-dropdown:hover .language-icon img {
        transform: rotate(135deg);
    }

    #placeholderText {
            position: absolute;
            color: white;
            font-size: 25px;
            text-align: center;
            z-index: 1;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            display: block;
    }

    .nav-button {
      transition: transform 0.3s ease;
    }

    .nav-button:hover {
      transform: scale(1.05);
    }

    .popup-button {
        border: 1px solid rgb(118, 116, 116);
        border-radius: 3px;
        background-color: rgb(244, 239, 239);
        color: #333;
        cursor: pointer;
        margin: 3px;
    }

    .popup-button:hover {
        border-color: rgb(118, 116, 116);
        background-color: rgba(214, 208, 208, 0.79);
    }

  </style>
  <script type="text/javascript">
    ! function(o, c) {
      var n = c.documentElement,
        t = " w-mod-";
      n.className += t + "js", ("ontouchstart" in o || o.DocumentTouch && c instanceof DocumentTouch) && (n.className += t + "touch")
    }(window, document);
  </script>
  <link href="assets/images/header-logo.png" rel="shortcut icon" type="image/x-icon" />
  <link href="assets/images/header-logo.png" rel="apple-touch-icon" />
</head>

<body class="body">
  <div class="page-wrapper">
    <div data-w-id="62b1beb3-378a-747e-b856-b5897757405b" data-animation="default" data-collapse="medium" data-duration="400" data-easing="ease" data-easing2="ease" role="banner" class="navbar w-nav">
      <div class="padding-global is-navbar">
        <div class="nav_container"><a href="index.php" class="nav_brand w-nav-brand"><img src="assets/images/logo.svg" loading="lazy" alt="toram logo white" class="nav_logo" /></a>
          <nav role="navigation" class="nav_menu w-nav-menu"><a data-w-id="ef0ddb50-9142-9530-5bfa-07dfd6c8233e" href="camera-selector.php#camera-library" class="nav_menu_link w-nav-link">Camera library</a><a data-w-id="ef0ddb50-9142-9530-5bfa-07dfd6c8233e" href="camera-selector.php#custom-data" class="nav_menu_link w-nav-link">Use custom data</a><a data-w-id="62b1beb3-378a-747e-b856-b58977574061" href="index.php" class="nav-button is-primary is-icon w-inline-block">
              <div class="text-block">Main menu</div>
              </a>
            <div class="locales-wrapper w-locales-list">
              <a href="settings.php#settings" class="language-dropdown w-dropdown">
                  <div data-w-id="d41d61b3-9c5d-61f3-6266-ddb0893b426e" class="language-dropdown-toggle w-dropdown-toggle">
                      <div class="language-dropdown-label"></div>
                      <div class="language-icon w-embed">
                          <img src="assets/images/settings-svgrepo-com.svg" alt="Icone langue" style="width: 120px; height: 20px;">
                      </div>
                  </div>
              </a>
            </div>
          </nav>
          <div class="nav_mobile-btn w-nav-button">
            <div class="menu-line line-1"></div>
            <div data-w-id="192edbaa-e67b-5383-34ab-1810613e72bb" class="menu-line line-2"></div>
            <div data-w-id="9b7c55ba-5832-411d-e91a-33b8a612d4ec" class="menu-line line-3"></div>
          </div>
        </div>
      </div>
    </div>
      </section>
      <section id="camera-library" data-w-id="110d382b-63c8-3d07-60c5-c487538326a9" class="section_reviews">
      <div class="container-large">
        <div class="section_header-block is-align-center"></div>
        <div class="section-content">
          <div class="review-grid" style="display: flex; gap: 30px;">
            <div class="review-grid_column" style="flex: 1 1 60%; margin-bottom: 30px;">
              <div class="card is-review" style="width: 100%; box-sizing: border-box; position: relative; font-size: 1.5em;">
                <div class="review-card_inner">
                  <div class="review-card_header">
                    <div class="review-card_name-wrapper" style="display: flex; align-items: center; justify-content: space-between;">
                      <div>
                        <div id="video-title" class="review-card_name" style="margin-left: 5px;"></div>
                      </div>
                    </div>
                  </div>

                  <div class="review-content" style="display: flex; gap: 30px;">
                    <div class="live-stream" style="flex: 1 1 60%;">
                      <iframe id="video-iframe" width="100%" height="500" 
                        src="" 
                        title="Live Stream" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen 
                        style="border: 1px solid #404852; border-radius: 12px; background-color: rgb(9, 11, 15)">
                      </iframe>
                    </div>

                    <div class="card is-review" style="flex: 1 1 40%; background-color:rgb(9, 11, 15); color: white; padding: 20px; border-radius: 8px; border: none; position: relative;">
                      
                      <button id="open-storage-btn" style="position: absolute; top: 8%; background: none; border: none; cursor: pointer; transform: translateY(-50%);">
                        <img src="assets/images/stockage-icon.svg" alt="SVG Button" style="width: 35px; height: 35px;">
                      </button>

                      <button id="open-history-btn" style="position: absolute; top: 8%; right: 20px; background: none; border: none; cursor: pointer; transform: translateY(-50%);">
                        <img src="assets/images/history-icon.svg" alt="SVG Button" style="width: 35px; height: 35px;">
                      </button>
                      
                      <h4 style="display: flex; justify-content: center; align-items: center;">Accident notifications</h4>
                      <div class="image-container" id="imageContainer" style="position: relative; width: 100%; height: 300px; border: 2px solid white; overflow: hidden; display: flex; justify-content: center; align-items: center; margin-top: 20px;">
                        
                        <p id="placeholderText">No accident notifications yet</p>
                    
                        <img id="notificationImage" src="" alt="Notification Image" style="max-width: 100%; max-height: 100%; position: absolute; display: none; z-index: 2;">
                      </div>
                      <div class="button-container" style="display: flex; justify-content: center; gap: 40px; margin-top: 20px;">
                        <button id="safe-button" class="btn approve-btn">Safe</button>
                        
                        <button id="accident-button" class="btn reject-btn">Accident</button>
                      </div>

                      <style>
                        .btn {
                          width: 200px; 
                          height: 50px;
                          display: flex;
                          justify-content: center;
                          align-items: center;
                          border: 2px solid transparent;
                          border-radius: 5px;
                          font-size: 20px;
                          color: white;
                          cursor: pointer;
                          text-align: center;
                          transition: all 0.3s ease;
                        }

                        .approve-btn {
                          background-color: #00b050;
                          border-color: #80ff80;
                        }

                        .approve-btn:hover {
                          box-shadow: 0 0 15px #80ff80;
                        }

                        .reject-btn {
                          background-color: #ff0000;
                          border-color: #ff8080;
                        }

                        .reject-btn:hover {
                          box-shadow: 0 0 15px #ff8080;
                        }
                      </style>
                    </div>
                  </div>

                  <div style="display: flex; justify-content: space-between; padding: 15px;">
                    <div style="display: flex;">
                        <a id="live-stream-button" 
                          class="nav-button is-secondary w-inline-block" 
                          style="font-size: 0.7em; border: 1px solid white; color: white; background-color: transparent; padding: 10px 20px;">
                          <img src="assets/images/yt-studio-logo-cropped.svg" alt="Icon" style="width: 24px; height: 24px">
                        </a>
                        <a id="osm-button"
                          class="nav-button is-secondary w-inline-block" 
                          style="font-size: 0.7em; border: 1px solid white; color: white; background-color: transparent; padding: 10px 20px;">
                          <img src="assets/images/Openstreetmap_logo.svg" alt="Icon" style="width: 24px; height: 24px">
                        </a>
                        <a id="launch-obs-button" href="#camera-library"
                          class="nav-button is-secondary w-inline-block" 
                          style="font-size: 0.7em; border: 1px solid white; color: white; background-color: transparent; padding: 10px 20px;">
                          <img src="assets/images/OBS_Studio_Logo.svg" alt="Icon" style="width: 24px; height: 24px">
                        </a>
                        <a id="launch-vlc-button" href="#camera-library"
                          class="nav-button is-secondary w-inline-block" 
                          style="font-size: 0.7em; border: 1px solid white; color: white; background-color: transparent; padding: 10px 20px;">
                          <img id="vlcIcon" src="assets/images/VLC_Icon.svg" alt="Icon" style="width: 24px; height: 24px">
                        </a>
                        <a id="launch-wfm-button" href="#camera-library"
                          class="nav-button is-secondary w-inline-block" 
                          style="font-size: 0.7em; border: 1px solid white; color: white; background-color: transparent; padding: 10px 20px;">
                          <img src="assets/images/Windows_Explorer.svg" alt="Icon" style="width: 24px; height: 24px">
                        </a>
                    </div>
                    <a id="launch-ai-button" href="#camera-library"
                      class="nav-button is-primary is-icon w-inline-block" 
                      style="font-size: 0.9em; padding: 10px 20px;">
                        <div class="text-block">Launch AI</div>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    </section>
      <section id="camera-map" data-w-id="110d382b-63c8-3d07-60c5-c487538326a9" class="section_reviews">
      <div class="container-large">
        <div class="section_header-block is-align-center"></div>
        <div class="section-content">
          <div class="review-grid" style="display: flex; gap: 30px;">
            <div class="review-grid_column" style="flex: 1 1 60%; margin-bottom: 30px;">
              <div class="card is-review" style="width: 100%; box-sizing: border-box; position: relative; font-size: 1.5em;">
                <div class="review-card_inner">
                  <div class="review-card_header">
                    <div class="review-card_name-wrapper" style="display: flex; align-items: center; justify-content: space-between;">
                      <div>
                        <div id="video-title" class="review-card_name" style="margin-left: 5px;"></div>
                      </div>
                    </div>
                  </div>

                  <div class="review-content" style="display: flex; gap: 30px;">
                    <div class="live-stream" style="flex: 1 1 60%;">
                      <div 
                          id="map" 
                          style="
                              height: 500px; 
                              width: 100%; 
                              border: 1px solid #ccc; 
                              border-radius: 12px; 
                              position: relative; 
                              z-index: 0; 
                              overflow: hidden;
                          ">
                      </div>
                    </div>
                  </div>

                  <div style="display: flex; justify-content: space-between; padding: 15px;">
                    <div style="display: flex; align-items:center;">
                        <a id="calculate" href="#camera-map"
                          class="nav-button is-secondary w-inline-block" 
                          style="font-size: 0.7em; border: 1px solid white; color: white; background-color: transparent; padding: 10px 20px; margin-right:10px;">
                          <div class="text-block">Reset route</div>
                        </a>
                        
                        <a id="findHospitalsBtn" href="#camera-map"
                          class="nav-button is-secondary w-inline-block" 
                          style="font-size: 0.7em; border: 1px solid white; color: white; background-color: transparent; padding: 10px 20px; margin-right:10px;">
                          <div class="text-block">Find nearby hospitals</div>
                        </a>

                        <input type="number" id="distance" value="20" min="1" style="width:67px; height:38px; color:#fff; background:#333; border:1px solid #fff; margin-right:10px; border-radius:8px; -webkit-appearance: none; -moz-appearance: none; appearance: none;" />
                        
                        <a id="transferToGoogleMapsBtn" href="#camera-map"
                          class="nav-button is-secondary w-inline-block" 
                          style="font-size: 0.7em; border: 1px solid white; color: white; background-color: transparent; padding: 10px 20px;">
                          <div class="text-block">Transfer to Google Maps</div>
                        </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    </main>
    <footer class="footer">
      <div class="padding-global"></div>
    </footer>
  </div>
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <script>

    // take as argument a file link
    // extract the given data out of the file
    // return its content
    async function loadTextFile(file) {
        try {
            const response = await fetch(file);
            if (!response.ok) {
                throw new Error('The file cannot be loaded');
            }
            const data = await response.text();
            return data;
        } catch (error) {
            console.error('Error loading file:', error);
            return null;
        }
    }

    // take as argument a file content (extracted from loadTextFile)
    // extract the cameras coordinates and split them in 2 strings
    // return the lat and lon from camera
    function extractCoordinatesCameraLocation(data) {
        const lines = data.split('\n');
        if (lines.length < 3) {
            console.error('The file does not contain enough lines.');
            return null;
        }

        const coordinatesLine = lines[2].trim();
        const [lat, lon] = coordinatesLine.split(',').map(coord => parseFloat(coord.trim()));

        if (isNaN(lat) || isNaN(lon)) {
            console.error('The coordinates are invalid.');
            return null;
        }

        return { lat, lon };
    }

    // take as argument a file content (extracted from loadTextFile)
    // extract the ambulance station coordinates and split them in 2 strings
    // return the lat and lon from ambulance station
    function extractCoordinatesAmbulanceLocation(data) {
        const lines = data.split('\n');
        if (lines.length < 4) {
            console.error('The file does not contain enough lines.');
            return null;
        }

        const coordinatesLine = lines[3].trim();
        const [lat, lon] = coordinatesLine.split(',').map(coord => parseFloat(coord.trim()));

        if (isNaN(lat) || isNaN(lon)) {
            console.error('The coordinates are invalid.');
            return null;
        }

        return { lat, lon };
    }

    // take as argument a file content (extracted from loadTextFile)
    // extract the link or ip adress of the camera's video flow
    // return the link
    function extractVideoLink(data) {
        const lines = data.split('\n');
        if (lines.length < 2) {
            console.error('The file does not contain enough lines.');
            return null;
        }

        const linkLine = lines[1].trim();
        return linkLine;
    }

    // take as argument a file content (extracted from loadTextFile)
    // extract tomtom api key
    // return the key
    function extractApiKey(data) {
        const lines = data.split('\n');
        if (lines.length < 13) {
            console.error('The file does not contain enough lines.');
            return null;
        }

        const apiKey = lines[12].trim();
        return apiKey;
    }

    // take as argument a file content (extracted from loadTextFile)
    // extract hexadecimal color for the line
    // return hexadecimal color
    function extractLineColor(data) {
        const lines = data.split('\n');
        if (lines.length < 13) {
            console.error('The file does not contain enough lines.');
            return;
        }

        const lineColor = lines[1].trim();
        return lineColor;
    }

    // take as argument a file content (extracted from loadTextFile)
    // extract the distance of the search radius for hospitals
    // return the distance
    function extractDefaultDistance(data) {
        const lines = data.split('\n');
        if (lines.length < 13) {
            console.error('The file does not contain enough lines.');
            return;
        }

        const defaultDistance = parseFloat(lines[0].trim());
        return defaultDistance;
    }

    // take as arguments the coordinates (lat and lon) and the link of the video
    // put the links of the map and the video in the youtube and openstreetmap button
    function updateMapLink(coordinates, link) {
        const osmButton = document.getElementById('osm-button');
        const lsbButton = document.getElementById('live-stream-button');
        const { lat, lon } = coordinates;

        const newUrl = `https://www.openstreetmap.org/?mlat=${lat}&mlon=${lon}#map=18/${lat}/${lon}&marker=${lat},${lon}`;
        const newUrl2 = `${link}`;

        osmButton.href = newUrl;
        lsbButton.href = newUrl2;
    }

    // executed when the page is loaded
    // initialize the openstreetviewmap, setting the view and adding the markers
    // use loadTextFile, to load the file "camera.txt" datas
    // use extractCoordinatesCameraLocation, to extract coordinates of the camera
    // use extractCoordinatesAmbulanceLocation, to extract coordinates of the ambulance station
    // use extractVideoLink, to extract video link
    // use extractDefaultDistance, to extract the default search radius
    // use updateMapLink, to update both link to video and map
    // add both camera and ambulance markers on the openstreetmap
    // put the settings value as default value for search radius
    let startCoordinates;
    let endCoordinates;
    let hospitalCoordinates;
    let map;
    let routeLayer;
    let hospitalRouteLayer;
    let routeColor;
    let apiKey;
    document.addEventListener("DOMContentLoaded", () => {
        const defaultCoords = [48.8566, 2.3522]; 
        map = L.map('map').setView(defaultCoords, 15);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(map);

        var ambulanceIcon = L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-yellow.png', 
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        });

        function sendCoordinatesCamera(lat, lon) {
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'actions/save_route.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            const data = `value1=${lat}, ${lon}&value2=&value3=`;
            xhr.send(data);

            xhr.onload = () => {
                if (xhr.status === 200) {
                    console.log('Data sent successfully:', xhr.responseText);
                } else {
                    console.error('Error sending data.');
                }
            };
        }

        function sendCoordinatesAmbulance(lat, lon) {
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'actions/save_route.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            const data = `value2=${lat}, ${lon}`;
            xhr.send(data);

            xhr.onload = () => {
                if (xhr.status === 200) {
                    console.log('Data sent successfully:', xhr.responseText);
                } else {
                    console.error('Error sending data.');
                }
            };
        }

        loadTextFile('data/camera.txt').then((data) => {
            if (data) {
                const coordinates = extractCoordinatesCameraLocation(data);
                const link = extractVideoLink(data);
                if (coordinates) {
                    const { lat, lon } = coordinates;

                    map.setView([lat, lon], 15);

                    L.marker([lat, lon]).addTo(map)
                        .bindPopup('<b>Camera location</b>')
                        .openPopup();

                    if (link) {
                        updateMapLink(coordinates, link);
                    }

                    sendCoordinatesCamera(lat, lon);
                }
                const coordinates2 = extractCoordinatesAmbulanceLocation(data);
                if (coordinates2) {
                    const { lat: lati, lon: loni } = coordinates2;

                    L.marker([lati, loni], { icon: ambulanceIcon }).addTo(map)
                        .bindPopup(`
                          <b>Ambulance station</b><br>
                          <button class="popup-button" onclick="calculateNewInitialRoute(${lati}, ${loni})">Define as ambulance departure location</button>
                        `);
                    
                        sendCoordinatesAmbulance(lati, loni);    
                }
            }
        });

        loadTextFile('data/settings.txt').then((data) => {
            if (data) {
                const defaultDistance = extractDefaultDistance(data);
                if (defaultDistance) {
                    const distanceInput = document.getElementById('distance');
                    if (distanceInput) {
                        distanceInput.value = defaultDistance;
                    }
                }
            }
        });

        searchHospitals();

        calculateInitialRoute();
    });

    let hospitalMarkers = [];

    async function searchHospitals() {
        try {
            const distanceInput = document.getElementById('distance');
            const distance = parseInt(distanceInput.value, 10) * 1000;
            if (isNaN(distance) || distance <= 0) {
                alert('Please enter a valid radius !');
                return;
            }

            const data = await loadTextFile('data/camera.txt');
            if (!data) {
                alert('Error loading camera\'s datas !');
                return;
            }

            const coordinates = extractCoordinatesCameraLocation(data);
            if (!coordinates) {
                alert('Camera coordinates are invalid.');
                return;
            }
            const { lat, lon } = coordinates;

            const overpassUrl = `https://overpass-api.de/api/interpreter?data=[out:json];(node["amenity"="hospital"](around:${distance},${lat},${lon});way["amenity"="hospital"](around:${distance},${lat},${lon});relation["amenity"="hospital"](around:${distance},${lat},${lon}););out center;`;

            const response = await fetch(overpassUrl);
            if (!response.ok) {
                throw new Error('Error when requesting API Overpass');
            }
            const result = await response.json();
            
            const distanceShow = parseInt(distanceInput.value, 10);
            if (result.elements.length === 0) {
                alert(`No hospital found in the specified radius. (${distanceShow} km)`);
                return;
            }

            hospitalMarkers.forEach(marker => marker.remove());
            hospitalMarkers = [];

            var hospitalIcon = L.icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png', 
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41]
            });

            result.elements.forEach((hospital) => {
                const hospitalLat = hospital.lat || hospital.center?.lat;
                const hospitalLon = hospital.lon || hospital.center?.lon;
                if (!hospitalLat || !hospitalLon) {
                    return;
                }

                const hospitalName = `${hospital.tags?.name} | Hospital` || 'Hospital';

                const marker = L.marker([hospitalLat, hospitalLon], { icon: hospitalIcon }).addTo(map);

                hospitalMarkers.push(marker);

                marker.bindPopup(`
                    <b>${hospitalName}</b><br>
                    <button class="popup-button" onclick="calculateHospitalRoute(${hospitalLat}, ${hospitalLon})">Directions to this hospital</button>
                    <br>
                    <button class="popup-button" onclick="calculateNewInitialRoute(${hospitalLat}, ${hospitalLon})">Define as ambulance departure location</button>
                `);
            });

        } catch (error) {
            console.error('Error :', error);
        }
    }

    document.getElementById('findHospitalsBtn').addEventListener('click', (event) => {
        event.preventDefault();
        searchHospitals();
    });

    document.getElementById('calculate').addEventListener('click', (event) => {
        event.preventDefault();
        calculateInitialRoute()
        if (hospitalRouteLayer) {
            map.removeLayer(hospitalRouteLayer);
        }
        hospitalLon = null;
        hospitalLat = null;

    });
    
    async function calculateInitialRoute() {

        const data = await loadTextFile('data/camera.txt');
        if (!data) {
            alert('Error loading camera\'s datas !');
            return;
        }

        const coordinates = extractCoordinatesAmbulanceLocation(data);
        if (!coordinates) {
            alert('Camera coordinates are invalid.');
            return;
        }
        const { lat, lon } = coordinates;

        const coordinatesCamera = extractCoordinatesCameraLocation(data);
        if (!coordinatesCamera) {
            alert('Camera coordinates are invalid.');
            return;
        }

        const { lat: lati, lon: loni } = coordinatesCamera;

        const data2 = await loadTextFile('data/settings.txt');
        if (!data2) {
            alert('Error loading datas !');
            return;
        }
      
        routeColor = extractLineColor(data2);
        apiKey = extractApiKey(data2);

        fetch(`https://api.tomtom.com/routing/1/calculateRoute/${lat},${lon}:${lati},${loni}/json?key=${apiKey}&traffic=true&travelMode=car`)
            .then(response => response.json())
            .then(data => {
                if (data.routes.length > 0) {
                    const routeData = data.routes[0];

                    const routeGeoJSON = {
                        type: 'FeatureCollection',
                        features: [{
                            type: 'Feature',
                            geometry: {
                                type: 'LineString',
                                coordinates: routeData.legs[0].points.map(point => [point.longitude, point.latitude])
                            }
                        }]
                    };

                    if (routeLayer) {
                        map.removeLayer(routeLayer);
                    }

                    routeLayer = L.geoJSON(routeGeoJSON, {
                        style: {
                            color: routeColor,
                            weight: 5
                        }
                    }).addTo(map);

                    const bounds = L.latLngBounds(routeGeoJSON.features[0].geometry.coordinates.map(coord => [coord[1], coord[0]]));

                    map.fitBounds(bounds);
                } else {
                    alert('No itinerary found.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
    }

    async function calculateNewInitialRoute(hospitalLat, hospitalLon) {

        const data = await loadTextFile('data/camera.txt');
        if (!data) {
            alert('Error loading camera\'s datas !');
            return;
        }

        const coordinatesCamera = extractCoordinatesCameraLocation(data);
        if (!coordinatesCamera) {
            alert('Camera coordinates are invalid.');
            return;
        }

        const { lat: lati, lon: loni } = coordinatesCamera;

        const data2 = await loadTextFile('data/settings.txt');
        if (!data2) {
            alert('Error loading datas !');
            return;
        }

        function sendCoordinatesAmbulance(lat, lon) {
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'actions/save_route.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            const data = `value2=${lat}, ${lon}`;
            xhr.send(data);

            xhr.onload = () => {
                if (xhr.status === 200) {
                    console.log('Data sent successfully:', xhr.responseText);
                } else {
                    console.error('Error sending data:', xhr.statusText);
                }
            };

            xhr.onerror = () => {
                console.error('Request failed');
            };
        }
        sendCoordinatesAmbulance(hospitalLat, hospitalLon);

        routeColor = extractLineColor(data2);
        apiKey = extractApiKey(data2);

        fetch(`https://api.tomtom.com/routing/1/calculateRoute/${hospitalLat},${hospitalLon}:${lati},${loni}/json?key=${apiKey}&traffic=true&travelMode=car`)
            .then(response => response.json())
            .then(data => {
                if (data.routes.length > 0) {
                    const routeData = data.routes[0];

                    const routeGeoJSON = {
                        type: 'FeatureCollection',
                        features: [{
                            type: 'Feature',
                            geometry: {
                                type: 'LineString',
                                coordinates: routeData.legs[0].points.map(point => [point.longitude, point.latitude])
                            }
                        }]
                    };

                    if (routeLayer) {
                        map.removeLayer(routeLayer);
                    }

                    routeLayer = L.geoJSON(routeGeoJSON, {
                        style: {
                            color: routeColor,
                            weight: 5
                        }
                    }).addTo(map);

                    const bounds = L.latLngBounds(routeGeoJSON.features[0].geometry.coordinates.map(coord => [coord[1], coord[0]]));

                    map.fitBounds(bounds);
                } else {
                    alert('No itinerary found.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }    
    
    async function calculateHospitalRoute(hospitalLat, hospitalLon) {

        const data = await loadTextFile('data/camera.txt');
        if (!data) {
            alert('Error loading camera\'s datas !');
            return;
        }

        const coordinatesCamera = extractCoordinatesCameraLocation(data);
        if (!coordinatesCamera) {
            alert('Camera coordinates are invalid.');
            return;
        }

        const { lat: lati, lon: loni } = coordinatesCamera;

        const data2 = await loadTextFile('data/settings.txt');
        if (!data2) {
            alert('Error loading datas !');
            return;
        }

        function sendCoordinatesHospital(lat, lon) {
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'actions/save_route.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            const data = `value3=${lat}, ${lon}`;
            xhr.send(data);

            xhr.onload = () => {
                if (xhr.status === 200) {
                    console.log('Data sent successfully:', xhr.responseText);
                } else {
                    console.error('Error sending data:', xhr.statusText);
                }
            };

            xhr.onerror = () => {
                console.error('Request failed');
            };
        }
        sendCoordinatesHospital(hospitalLat, hospitalLon);

        routeColor = extractLineColor(data2);
        apiKey = extractApiKey(data2);

        fetch(`https://api.tomtom.com/routing/1/calculateRoute/${hospitalLat},${hospitalLon}:${lati},${loni}/json?key=${apiKey}&traffic=true&travelMode=car`)
            .then(response => response.json())
            .then(data => {
                if (data.routes.length > 0) {
                    const routeData = data.routes[0];

                    const routeGeoJSON = {
                        type: 'FeatureCollection',
                        features: [{
                            type: 'Feature',
                            geometry: {
                                type: 'LineString',
                                coordinates: routeData.legs[0].points.map(point => [point.longitude, point.latitude])
                            }
                        }]
                    };

                    if (hospitalRouteLayer) {
                        map.removeLayer(hospitalRouteLayer);
                    }

                    hospitalRouteLayer = L.geoJSON(routeGeoJSON, {
                        style: {
                            color: routeColor,
                            weight: 5
                        }
                    }).addTo(map);

                    const bounds = L.latLngBounds(routeGeoJSON.features[0].geometry.coordinates.map(coord => [coord[1], coord[0]]));

                    map.fitBounds(bounds);
                } else {
                    alert('No itinerary found.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }     

    document.getElementById('transferToGoogleMapsBtn').addEventListener('click', async (event) => {
        event.preventDefault();

        const data = await loadTextFile('data/route.txt');
        if (!data) {
            alert('Error loading file data!');
            return;
        }

        const lines = data.split('\n').map(line => line.trim()).filter(line => line !== '');

        if (lines.length < 2) {
            alert('Le fichier ne contient pas assez de données pour un itinéraire.');
            return;
        }

        const [originLat, originLon] = lines[1].split(',').map(coord => coord.trim());
        const [destinationLat, destinationLon] = lines[0].split(',').map(coord => coord.trim());
        let waypoints = '';

        let googleMapsUrl;

        if (lines.length === 3) {
            const [destinationLat, destinationLon] = lines[2].split(',').map(coord => coord.trim());
            const [waypointLat, waypointLon] = lines[0].split(',').map(coord => coord.trim());
            waypoints = `${waypointLat},${waypointLon}`;
            googleMapsUrl = `https://www.google.com/maps/dir/?api=1&origin=${originLat},${originLon}&waypoints=${waypoints}&destination=${destinationLat},${destinationLon}&travelmode=driving`;
        } else {
            googleMapsUrl = `https://www.google.com/maps/dir/?api=1&origin=${originLat},${originLon}&destination=${destinationLat},${destinationLon}&travelmode=driving`;
        }

        window.open(googleMapsUrl, '_blank');
    });
        
    // HAS NOTHING TO DO WITH THE OPENSTREETMAP SYSTEM ========================================================================================

    // executed when the page is loaded
    // make the video work
    async function loadVideoData() {
      try {
        const response = await fetch('data/camera.txt');
        const text = await response.text();
        const lines = text.split('\n');
        const title = lines[0];
        const videoURL = lines[1];

        const urlPattern = /^(https?:\/\/|ftp:\/\/|www\.)/i;
        const ipPattern = /^(https?:\/\/)?([0-9]{1,3}\.){3}[0-9]{1,3}/;

        if (!urlPattern.test(videoURL) && !ipPattern.test(videoURL)) {
          document.getElementById('video-title').textContent = title;
          const videoIframe = document.getElementById('video-iframe');
          videoIframe.srcdoc = `
        <html>
          <body style="background-color:rgb(9, 11, 15); color: white; font-size: 30px; font-family: 'Arial', sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0;">
            <div style="text-align: center; line-height: 1.5;">
              The requested URL is either <br> invalid or a local file has been provided,<br> and therefore cannot be displayed.
            </div>
          </body>
        </html>
      `;
          return;
        }

        document.getElementById('video-title').textContent = title;
        const videoIframe = document.getElementById('video-iframe');
        const embedURL = videoURL.replace("watch?v=", "embed/");
        videoIframe.src = `${embedURL}?autoplay=1&mute=1&fs=0`;

      } catch (error) {
        console.error('Error loading video:', error);
        const videoIframe = document.getElementById('video-iframe');
        videoIframe.srcdoc = `
        <html>
          <body style="background-color:rgb(9, 11, 15); color: white; font-size: 30px; font-family: 'Arial', sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0;">
            <div style="text-align: center; line-height: 1.5;">
              Error loading<br>video data.<br>Please try again later.
            </div>
          </body>
        </html>
      `;
      }
    }

    window.onload = loadVideoData;

    async function openLinkFromFile() {
      try {
        const response = await fetch('data/camera.txt');
        const text = await response.text();
        const lines = text.split('\n');
        if (lines.length > 1) {
            const link = lines[1].trim();
            window.open(link, '_blank');
        } else {
            console.error('The file does not contain enough lines.');
        }
      } catch (error) {
        console.error('Error loading file:', error);
      }
    }

    document.getElementById('launch-ai-button').addEventListener('click', function(event) {
      event.preventDefault();
      fetch('actions/launch_ai.php', {
          method: 'POST',
      })
      .catch(error => {
          console.error('Error:', error);
      });
    });

    let vlcRunning = false;
    const vlcIcon = document.getElementById('vlcIcon');

    document.getElementById('launch-vlc-button').addEventListener('click', function(event) {
      event.preventDefault();
      if (vlcRunning) {
        vlcIcon.src = 'assets/images/VLC_Icon.svg';
          vlcRunning = false;

          fetch('actions/stop_vlc.php', {
              method: 'POST',
          })
          .catch(error => {
              console.error('Error:', error);
          });
      } else {
          vlcIcon.src = 'assets/images/logovlc.svg';
          vlcRunning = true;

          fetch('actions/launch_vlc.php', {
              method: 'POST',
          })
          .catch(error => {
              console.error('Error:', error);
          });
      }
    });

    document.getElementById('launch-obs-button').addEventListener('click', function(event) {
      event.preventDefault();
      fetch('actions/launch_obs.php', {
          method: 'POST',
          })
      .then(response => {
          if (!response.ok) {
              throw new Error('Network response was not ok');
          }
          return response.text();
      })
      .then(data => {
          console.log('Success:', data);
      })
      .catch(error => {
          console.error('Error:', error);
      });
    });

    document.getElementById('launch-wfm-button').addEventListener('click', function(event) {
      event.preventDefault();
      fetch('actions/open_detections_folder.php', {
          method: 'POST',
          })
      .then(response => {
          if (!response.ok) {
              throw new Error('Network response was not ok');
          }
          return response.text();
      })
      .then(data => {
          console.log('Success:', data);
      })
      .catch(error => {
          console.error('Error:', error);
      });
    });

    document.getElementById('open-history-btn').addEventListener('click', function(event) {
      event.preventDefault();
      fetch('actions/open_history.php', {
          method: 'POST',
          })
      .then(response => {
          if (!response.ok) {
              throw new Error('Network response was not ok');
          }
          return response.text();
      })
      .then(data => {
          console.log('Success:', data);
      })
      .catch(error => {
          console.error('Error:', error);
      });
    });

    document.getElementById('open-storage-btn').addEventListener('click', function(event) {
      event.preventDefault();
      fetch('actions/open_archive.php', {
          method: 'POST',
          })
      .then(response => {
          if (!response.ok) {
              throw new Error('Network response was not ok');
          }
          return response.text();
      })
      .then(data => {
          console.log('Success:', data);
      })
      .catch(error => {
          console.error('Error:', error);
      });
    });

    document.addEventListener("DOMContentLoaded", () => {
      const safeButton = document.getElementById("safe-button");
      safeButton.addEventListener("click", () => {
          try {
              const container = document.getElementById('imageContainer');
              const placeholderText = document.getElementById('placeholderText');
              const images = container.getElementsByTagName('img');
              const imagesArray = Array.from(images);
              imagesArray.forEach(img => {
                  container.removeChild(img);
              });
              placeholderText.style.display = 'block';
              fetch('actions/mark_safe.php', {
                  method: 'POST',
                  headers: {
                      'Content-Type': 'application/x-www-form-urlencoded',
                  },
                  body: 'action=lancerScript'
              })
              .then(response => response.text())
              .then(data => {
                  console.log('PHP script executed :', data);
              })
              .catch(error => {
                  console.error('Error when executing PHP script :', error);
              });
          } catch (error) {
              console.error('Error deleting images :', error);
          }
      });

      const accidentButton = document.getElementById("accident-button");
      accidentButton.addEventListener("click", () => {
        try {
          const container = document.getElementById('imageContainer'); 
          const placeholderText = document.getElementById('placeholderText'); 
          const images = container.querySelectorAll('img:not(#notificationImage)');

          if (images.length > 0) {
            window.location.href = "#camera-map";
            images.forEach(img => container.removeChild(img));
            placeholderText.style.display = 'block';

            fetch('actions/mark_accident.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'action=lancerScript'
            })
            .then(response => response.text())
            .then(data => console.log('PHP script executed :', data))
            .catch(error => console.error('Error when executing PHP script :', error));
            
          } else {
            console.log("No images to process. No redirection.");
          }
        } catch (error) {
          console.error('Error deleting images :', error);
        }
      });
    });

    document.addEventListener('DOMContentLoaded', function () {
      const audio = new Audio('assets/sounds/windows-xp-error-sound.mp3');
      audio.volume = 0.2;

      let isButtonPressed = false;

      function fetchImages() {
        if (isButtonPressed) {
          isButtonPressed = false;
          setTimeout(fetchImages, 1000);
          return;
        }

        fetch('actions/fetch_detections.php')
          .then(response => response.text())
          .then(data => {
            console.log(data);
            try {
              const images = JSON.parse(data);
              const container = document.getElementById('imageContainer');
              const placeholderText = document.getElementById('placeholderText');

              const existingImages = container.querySelectorAll('img:not(#notificationImage)');
              const imgCount = existingImages.length;

              console.log(`Number of images in container: ${imgCount}`);

              if (imgCount === 0 && images.length > 0) {
                const image = images[0];
                const imgElement = document.createElement('img');
                imgElement.src = 'storage/pending/' + image;
                imgElement.alt = image;
                imgElement.style.width = '100%';
                imgElement.style.height = '100%';
                imgElement.style.objectFit = 'cover';
                container.appendChild(imgElement);

                audio.play();
                placeholderText.style.display = 'none';
              }

              if (container.querySelectorAll('img:not(#notificationImage)').length === 0) {
                placeholderText.style.display = 'block';
              } else {
                placeholderText.style.display = 'none';
              }
            } catch (error) {
              console.error('JSON parsing error:', error);
            }
          })
          .catch(error => console.error('Image recovery error:', error));
      }

      setInterval(fetchImages, 1000);

      document.getElementById('accident-button').addEventListener('click', function () {
        isButtonPressed = true;
      });

      document.getElementById('safe-button').addEventListener('click', function () {
        isButtonPressed = true;
      });
    });
  </script>
</body>

</html>

<?php
# reset notifications history and route
include __DIR__ . '/actions/reset_notifications.php';
include __DIR__ . '/actions/reset_route.php';
?>

