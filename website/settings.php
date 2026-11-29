<?php
require_once __DIR__ . '/config/paths.php';
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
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
  <link href="assets/images/header-logo.png" rel="shortcut icon" type="image/x-icon" />
  <style>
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

        .nav-button {
            transition: transform 0.3s ease;
        }

        .nav-button:hover {
            transform: scale(1.05);
        }

        .button {
            transition: transform 0.3s ease;
        }

        .button:hover {
            transform: scale(1.05);
        }
    </style>
    <script>
        function loadData() {
            fetch('data/settings.txt', { cache: 'no-store' })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.text();
                })
                .then(data => {
                    const lines = data.split('\n');
                    document.getElementById('Hospital search radius').value = lines[0] || '';
                    document.getElementById('Itinerary color').value = lines[1] || '';
                    document.getElementById('Webcam source number').value = lines[2] || '';
                    // document.getElementById('OBS Hostname').value = lines[3] || '';
                    // document.getElementById('OBS Port').value = lines[4] || '';
                    // document.getElementById('OBS Password').value = lines[5] || '';
                    // document.getElementById('OBS Scene').value = lines[6] || '';
                    // document.getElementById('OBS Source').value = lines[7] || '';
                    document.getElementById('Python Path').value = lines[8] || '';
                    document.getElementById('VLC Path').value = lines[9] || '';
                    document.getElementById('OBS Path').value = lines[10] || '';
                    document.getElementById('YoloV5 Folder Path').value = lines[11] || '';
                    document.getElementById('TomTom API Key').value = lines[12] || '';
                })
                .catch(error => console.error('There was a problem with the fetch operation:', error));
        }

        document.addEventListener('DOMContentLoaded', loadData);
    </script>
</head>

<body class="body">
    <div class="page-wrapper">
        <div class="navbar w-nav">
            <div class="padding-global is-navbar">
                <div class="nav_container"><a href="index.php" class="nav_brand w-nav-brand"><img src="assets/images/logo.svg" loading="lazy" alt="toram logo white" class="nav_logo" /></a>
                    <nav role="navigation" class="nav_menu w-nav-menu">
                        <a href="camera-selector.php#camera-library" class="nav_menu_link w-nav-link">Try it !</a>
                        <a href="index.php" class="nav-button is-primary is-icon w-inline-block">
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
                    </nav>
                    <div class="nav_mobile-btn w-nav-button">
                        <div class="menu-line line-1"></div>
                        <div class="menu-line line-2"></div>
                        <div class="menu-line line-3"></div>
                    </div>
                </div>
            </div>
        </div>
        <section id="settings" class="section_cta">
            <div class="container-large">
                <div class="cta-wrapper">
                    <div class="cta-inner">
                        <div class="section_header-block is-align-center">
                            <h2 class="section-header_h2 is-align-center">Settings</h2>
                            <div class="margin-top margin-small">
                                <p class="text-size-medium is-align-center">Change your settings.</p>
                            </div>
                            <div class="margin-top margin-small">
                                <p class="text-size-medium is-align-center">Note: If you're having trouble with the text not updating, please clear your browser's cache.</p>
                            </div>
                            <div class="margin-top margin-small">
                                <p class="text-size-medium is-align-center"></p>
                            </div>
                            <div class="margin-top margin-small">
                                <p class="text-size-medium is-align-center"></p>
                            </div>
                            <div class="cta-form_wrapper">
                                <div class="cta-form-block w-form">
                                    <form id="wf-form-cta-form" method="post" action="actions/save_settings.php" class="cta-form">
                                        <div class="form-field-wrapper">
                                            <label for="Hospital search radius" class="form-label">Hospital search radius</label>
                                            <input class="form-field w-input" maxlength="500" name="Hospital search radius" required type="text" placeholder="Ex: 10 (km)" id="Hospital search radius"/>
                                            <div wr-type="error" class="form-field-error">Please enter valid data</div>
                                        </div>
                                        <div class="form-field-wrapper">
                                            <label for="Itinerary color" class="form-label">Itinerary color</label>
                                            <div style="display: flex; align-items: center;">
                                                <input class="form-field w-input" maxlength="500" name="Itinerary color" required type="text" placeholder="Ex: #0000FF" id="Itinerary color"/>
                                                <img src="assets/images/paint-brush-brush-svgrepo-com.svg" id="color-picker-icon" alt="Pipette" style="cursor: pointer; width: 35px; height: 35px; margin-left: 10px;">
                                            </div>
                                            <input type="color" id="color-picker" style="display: none;" />
                                            <div wr-type="error" class="form-field-error">Please enter valid data</div>
                                        </div>
                                        <div class="margin-top margin-small">
                                            <p class="text-size-medium is-align-center"></p>
                                        </div>
                                        <div class="form-field-wrapper">
                                            <label for="Webcam source number" class="form-label">Webcam source number</label>
                                            <input class="form-field w-input" maxlength="500" name="Webcam source number" required type="text" placeholder="Ex: 0" id="Webcam source number"/>
                                            <div wr-type="error" class="form-field-error">Please enter valid data</div>
                                        </div>
                                        <div class="margin-top margin-small">
                                            <p class="text-size-medium is-align-center"></p>
                                        </div>
                                        <!-- <div class="form-field-wrapper">
                                            <label for="OBS Hostname" class="form-label">OBS Hostname</label>
                                            <input class="form-field w-input" maxlength="500" name="OBS Hostname" required type="text" placeholder="OBS WebSocket host" id="OBS Hostname"/>
                                            <div wr-type="error" class="form-field-error">Please enter valid data</div>
                                        </div>
                                        <div class="form-field-wrapper">
                                            <label for="OBS Port" class="form-label">OBS Port</label>
                                            <input class="form-field w-input" maxlength="500" name="OBS Port" required type="text" placeholder="OBS WebSocket port" id="OBS Port"/>
                                            <div wr-type="error" class="form-field-error">Please enter valid data</div>
                                        </div>
                                        <div class="form-field-wrapper">
                                            <label for="OBS Password" class="form-label">OBS Password</label>
                                            <input class="form-field w-input" maxlength="500" name="OBS Password" required type="text" placeholder="OBS WebSocket password" id="OBS Password"/>
                                            <div wr-type="error" class="form-field-error">Please enter valid data</div>
                                        </div>
                                        <div class="form-field-wrapper">
                                            <label for="OBS Scene" class="form-label">OBS Scene</label>
                                            <input class="form-field w-input" maxlength="500" name="OBS Scene" required type="text" placeholder="OBS scene name" id="OBS Scene"/>
                                            <div wr-type="error" class="form-field-error">Please enter valid data</div>
                                        </div>
                                        <div class="form-field-wrapper">
                                            <label for="OBS Source" class="form-label">OBS Source</label>
                                            <input class="form-field w-input" maxlength="500" name="OBS Source" required type="text" placeholder="OBS source name" id="OBS Source"/>
                                            <div wr-type="error" class="form-field-error">Please enter valid data</div>
                                        </div>
                                        <div class="margin-top margin-small">
                                            <p class="text-size-medium is-align-center"></p>
                                        </div> -->
                                        <div class="form-field-wrapper">
                                            <label for="Python Path" class="form-label">Python Path</label>
                                            <input class="form-field w-input" maxlength="500" name="Python Path" required type="text" placeholder="Ex: C:/path/to/python.exe" id="Python Path"/>
                                            <div wr-type="error" class="form-field-error">Please enter valid data</div>
                                        </div>
                                        <div class="form-field-wrapper">
                                            <label for="VLC Path" class="form-label">VLC Path</label>
                                            <input class="form-field w-input" maxlength="500" name="VLC Path" required type="text" placeholder="Ex: C:\path\to\vlc.exe" id="VLC Path"/>
                                            <div wr-type="error" class="form-field-error">Please enter valid data</div>
                                        </div>
                                        <div class="form-field-wrapper">
                                            <label for="OBS Path" class="form-label">OBS Path</label>
                                            <input class="form-field w-input" maxlength="500" name="OBS Path" required type="text" placeholder="Ex: C:\path\to\OBS Studio.lnk" id="OBS Path"/>
                                            <div wr-type="error" class="form-field-error">Please enter valid data</div>
                                        </div>
                                        <div class="form-field-wrapper">
                                            <label for="YoloV5 Folder Path" class="form-label">YoloV5 Folder Path</label>
                                            <input class="form-field w-input" maxlength="500" name="YoloV5 Folder Path" required type="text" placeholder="Ex: C:/path/to/toram/ai/yolov5" id="YoloV5 Folder Path"/>
                                            <div wr-type="error" class="form-field-error">Please enter valid data</div>
                                        </div>
                                        <div class="margin-top margin-small">
                                            <p class="text-size-medium is-align-center"></p>
                                        </div>
                                        <div class="form-field-wrapper">
                                            <label for="TomTom API Key" class="form-label">TomTom API Key</label>
                                            <input class="form-field w-input" maxlength="500" name="TomTom API Key" required type="text" placeholder="Your TomTom API key" id="TomTom API Key"/>
                                            <div wr-type="error" class="form-field-error">Please enter valid data</div>
                                        </div>
                                        <button type="submit" class="button is-primary is-icon w-inline-block">
                                            <div class="text-block">Update your settings</div>
                                        </button>
                                        <div class="margin-top margin-small">
                                            <p class="text-size-medium is-align-center"></p>
                                        </div>
                                        <button id="reset-button" class="nav-button is-secondary w-inline-block" style="font-size: 1.0em; border: 2px solid white; color: white; background-color: transparent; padding: 15px 100px; margin-left: 0px; margin-right: 0px;">
                                        <div class="text-block">Reset your settings</div>
                                        </button>
                                        <div class="margin-top margin-small">
                                            <p class="text-size-medium is-align-center"></p>
                                        </div>
                                        <div class="margin-top margin-small">
                                            <p class="text-size-medium is-align-center"></p>
                                        </div>
                                        <button id="clear-cache" class="nav-button is-secondary w-inline-block" style="font-size: 1.0em; border: 2px solid white; color: white; background-color: transparent; padding: 15px 100px; margin-left: 0px; margin-right: 0px;">
                                        <div class="text-block">Clear cache</div>
                                        </button>
                                        <div class="margin-top margin-small">
                                            <p class="text-size-medium is-align-center"></p>
                                        </div>
                                        <button id="clear-storage" class="nav-button is-secondary w-inline-block" style="font-size: 1.0em; border: 2px solid white; color: white; background-color: transparent; padding: 15px 100px; margin-left: 0px; margin-right: 0px;">
                                        <div class="text-block">Clear storage</div>
                                        </button>
                                    </form>
                                    <div class="cta-form_success-message w-form-done">
                                        <div class="card is-cta">
                                            <div class="text-size-medium">AI launch in progress. Please wait...</div>
                                        </div>
                                    </div>
                                    <div class="w-form-fail">
                                        <div>Oops! Something went wrong while submitting the form.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <footer class="footer">
            <div class="padding-global"></div>
        </footer>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    
    <script>
        $('[wr-type="error"]').hide();
        $('.error').removeClass('error');

        $('[type="submit"]').click(function (e) {
            e.preventDefault();

            let formErrors = false;
            let formData = {};

            $('[required]').each(function () {
                if ($(this).val().trim() === '') {
                    $(this).parent().find('[wr-type="error"]').show();
                    $(this).addClass('error');
                    formErrors = true;
                } else {
                    formData[$(this).attr('name')] = $(this).val().trim();
                }
            });

            console.log('Form Data:', formData);

            if (!formErrors) {
                $.ajax({
                    type: 'POST',
                    url: 'actions/save_settings.php',
                    data: formData,
                    success: function (response) {
                        console.log('Form submitted successfully:', response);
                        window.location.href = 'index.php';
                    },
                    error: function (error) {
                        console.error('Error submitting form:', error);
                    }
                });
            }
        });

        $('#reset-button').click(function (e) {
            e.preventDefault();

            $.ajax({
                type: 'POST',
                url: 'actions/reset_settings.php',
                success: function (response) {
                    console.log('Settings reset:', response);
                    
                    window.location.href = 'index.php';
                },
                error: function (error) {
                    console.error('Error resetting settings:', error);
                }
            });
        });

        $('#clear-cache').click(function (e) {
            e.preventDefault();

            $.ajax({
                type: 'POST',
                url: 'actions/clear_cache.php',
                success: function (response) {
                    console.log('Cache cleared:', response);
                    
                    window.location.href = 'index.php';
                },
                error: function (error) {
                    console.error('Error clearing cache:', error);
                }
            });
        });

        $('#clear-storage').click(function (e) {
            e.preventDefault();

            $.ajax({
                type: 'POST',
                url: 'actions/clear_archive.php',
                success: function (response) {
                    console.log('Storage cleared:', response);
                    
                    window.location.href = 'index.php';
                },
                error: function (error) {
                    console.error('Error clearing storage:', error);
                }
            });
        });

        document.getElementById('color-picker-icon').addEventListener('click', function() {
            document.getElementById('color-picker').click();
        });

        document.getElementById('color-picker').addEventListener('input', function() {
            var selectedColor = document.getElementById('color-picker').value;
            document.getElementById('Itinerary color').value = selectedColor;
        });
    </script>
</body>

</html>