<!DOCTYPE html>
<html>
<head>
  <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY"></script>
</head>
<body>
  <div id="map" style="height: 500px;"></div>
  <script>
    const clientLat = -1.2921;
    const clientLng = 36.8219;
    const map = new google.maps.Map(document.getElementById("map"), {
      zoom: 14,
      center: { lat: clientLat, lng: clientLng }
    });
    new google.maps.Marker({
      position: { lat: clientLat, lng: clientLng },
      map: map,
      title: "Client Location"
    });
  </script>
</body>
</html>