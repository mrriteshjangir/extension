<?php
function getLocation()
{
    echo '
    <script>

    const d = new Date();
    d.setTime(d.getTime() + (15 * 60 * 1000));
    let expires = "expires = " + d.toUTCString();

    function getCoordintes() {
        var options = {
            enableHighAccuracy: true,
            timeout: 5000,
            maximumAge: 0
        };

        function success(pos) {
            var crd = pos.coords;
            var lat = crd.latitude.toString();
            var lng = crd.longitude.toString();
            var coordinates = [lat, lng];
            getCity(coordinates);
            return;
        }

        function error(err) {
            console.warn(`ERROR(${err.code}): ${err.message}`);
        }

        navigator.geolocation.getCurrentPosition(success, error, options);
        
        
        return true;
    }

    // Step 2: Get city name
    function getCity(coordinates) {
        var xhr = new XMLHttpRequest();
        var lat = coordinates[0];
        var lng = coordinates[1];

        xhr.open("GET", "https://us1.locationiq.com/v1/reverse.php?key=pk.7b51c5796f7853fb162f94bf4e6ed6c4&lat=" +
            lat + "&lon=" + lng + "&format=json", true);
        xhr.send();
        xhr.onreadystatechange = processRequest;
        xhr.addEventListener("readystatechange", processRequest, false);

        function processRequest(e) {
            if (xhr.readyState == 4 && xhr.status == 200) {
                var response = JSON.parse(xhr.responseText);
                var city = response.address.city;
                
                document.cookie = "visiterCity" + "=" + city + ";" + expires + ";";
                checkCookie();
                return;
            }
        }
    }
    
    function getCookie(cname) {
      let name = cname + "=";
      let decodedCookie = decodeURIComponent(document.cookie);
      let ca = decodedCookie.split(";");
      for(let i = 0; i <ca.length; i++) {
        let c = ca[i];
        while (c.charAt(0) == " ") {
          c = c.substring(1);
        }
        if (c.indexOf(name) == 0) {
          return c.substring(name.length, c.length);
        }
      }
      return "";
    }
    
    function checkCookie() {
      let visiterCity = getCookie("visiterCity");
      if (visiterCity != "") {
        window.location.reload();
      } else {
        getCoordintes();
      }
    }
    
    checkCookie();
    
    </script>
    ';

    return;
}

if (!isset($_COOKIE['visiterCity'])) {
    getLocation();
    $visiterCity = "none";
} else {
    $visiterCity = $_COOKIE['visiterCity'];
}