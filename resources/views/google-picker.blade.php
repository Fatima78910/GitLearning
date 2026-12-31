
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Import From Google Drive</title>
</head>

<body>

    <h1>Import From Google Drive</h1>

    <!-- Button to open Google Picker -->
    <button id="pickerButton" onclick="openPicker()" disabled>
        Import From Google Drive
    </button>

    <script>

        // Step 1: Receive credentials from Laravel Controller
        const API_KEY = @json($apiKey);
        const APP_ID = @json($appId);
        const ACCESS_TOKEN = @json($accessToken);

        // Track whether Google Picker API has loaded
        let pickerLoaded = false;


        // Step 2: Load Google Picker library
        function loadPicker() {

            gapi.load('picker', {

                callback: function () {

                    pickerLoaded = true;

                    // Enable button after Picker loads
                    document.getElementById('pickerButton').disabled = false;

                    console.log('Google Picker loaded successfully!');
                }

            });

        }


        // Step 3: Open Google Picker when button is clicked
        function openPicker() {

            if (!pickerLoaded) {

                alert('Google Picker is not loaded yet!');
                return;

            }

            // Create Google Drive documents view
            const view = new google.picker.View(
                google.picker.ViewId.DOCS
            );

            // Build Google Picker
            const picker = new google.picker.PickerBuilder()

                .setDeveloperKey(API_KEY)

                .setAppId(APP_ID)

                .setOAuthToken(ACCESS_TOKEN)

                .addView(view)

                .setCallback(pickerCallback)

                .build();

            // Display Google Picker
            picker.setVisible(true);

        }


        // Step 4: Handle selected Google Drive files
        function pickerCallback(data) {

            if (data.action === google.picker.Action.PICKED) {

                console.log('Selected files:', data.docs);

                alert(
                    data.docs.length +
                    ' file(s) selected successfully!'
                );

            }

            // Handle user closing Picker
            else if (data.action === google.picker.Action.CANCEL) {

                console.log('Google Picker cancelled.');

            }

        }

    </script>


    <!-- Step 5: Load Google API JavaScript library -->
    <script src="https://apis.google.com/js/api.js?onload=loadPicker"></script>


</body>
</html>
