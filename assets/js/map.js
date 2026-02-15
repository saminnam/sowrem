 function initMap() {
        /* ==========================
       MAP INITIALIZATION
    ========================== */
        const map = new google.maps.Map(document.getElementById("map"), {
          center: { lat: 11.0168, lng: 76.9558 }, // Tamil Nadu center
          zoom: 8,
          minZoom: 8,
          maxZoom: 8,
          gestureHandling: "cooperative",
          scrollwheel: true,

          styles: [
            /* BASIC LAND GEOMETRY */
            {
              elementType: "geometry",
              stylers: [{ color: "#ffffff", background: "#ffffff" }],
            },

            /* HIDE ALL NATURAL FEATURES */
            // Hide forests, parks, natural reserves
            {
              featureType: "landscape.natural",
              elementType: "geometry.fill",
              stylers: [{ visibility: "off" }],
            },
            {
              featureType: "landscape.natural.landcover",
              stylers: [{ visibility: "off" }],
            },
            {
              featureType: "landscape.natural.terrain",
              stylers: [{ visibility: "off" }],
            },

            /* HIDE ALL LABELS */
            {
              featureType: "administrative",
              elementType: "labels",
              stylers: [{ visibility: "off" }],
            },
            {
              featureType: "administrative.country",
              elementType: "labels",
              stylers: [{ visibility: "off" }],
            },
            {
              featureType: "administrative.province",
              elementType: "labels",
              stylers: [{ visibility: "off" }],
            },

            /* HIDE ROADS AND TRANSPORT */
            {
              featureType: "road",
              stylers: [{ visibility: "off" }],
            },
            {
              featureType: "road.highway",
              stylers: [{ visibility: "off" }],
            },
            {
              featureType: "road.arterial",
              stylers: [{ visibility: "off" }],
            },
            {
              featureType: "road.local",
              stylers: [{ visibility: "off" }],
            },

            /* HIDE POINTS OF INTEREST */
            {
              featureType: "poi",
              stylers: [{ visibility: "off" }],
            },
            {
              featureType: "poi.park",
              stylers: [{ visibility: "off" }],
            },
            {
              featureType: "poi.sports_complex",
              stylers: [{ visibility: "off" }],
            },
            {
              featureType: "poi.government",
              stylers: [{ visibility: "off" }],
            },

            /* HIDE TRANSPORT */
            {
              featureType: "transit",
              stylers: [{ visibility: "off" }],
            },
            {
              featureType: "transit.station",
              stylers: [{ visibility: "off" }],
            },

            /* INDIA OUTER BORDER */
            {
              featureType: "administrative.country",
              elementType: "geometry.stroke",
              stylers: [{ color: "#4caf50" }, { weight: 2 }],
            },

            /* HIDE ALL TEXT LABELS */
            {
              featureType: "all",
              elementType: "labels.text",
              stylers: [{ visibility: "off" }],
            },
            {
              featureType: "all",
              elementType: "labels.icon",
              stylers: [{ visibility: "off" }],
            },
          ],

          restriction: {
            latLngBounds: { north: 37, south: 6, west: 68, east: 97 },
            strictBounds: false,
          },

          // Additional options to minimize details
          disableDefaultUI: true,
          gestureHandling: "greedy",
        });

        /* ==========================
       LOAD INDIA STATE BORDERS
    ========================== */
        map.data.loadGeoJson(
          "https://raw.githubusercontent.com/geohacker/india/master/district/india_district.geojson"
        );
        

        /* ==========================
       STATE STYLING - SIMPLIFIED
    ========================== */
        map.data.setStyle((feature) => {
          const stateName = feature.getProperty("NAME_1");
          const districtName = feature.getProperty("NAME_2");

          // Tamil Nadu districts
          if (stateName === "Tamil Nadu") {
            return {
              fillColor: "#f5f5f5",
              fillOpacity: 0.1,
              strokeColor: "#0c8a763d",
              strokeWeight: 0.8,
              strokeOpacity: 0.7,
              zIndex: 1,
            };
          }

          // Other Indian states - very faint
          return {
            fillColor: "#f0f0f0",
            fillOpacity: 0.05,
            strokeColor: "#bdbdbd",
            strokeWeight: 0.5,
            strokeOpacity: 0.3,
            zIndex: 0,
          };
        });

        /* ==========================
       HOVER EFFECTS FOR DISTRICTS
    ========================== */
        map.data.addListener("mouseover", function (event) {
          const stateName = event.feature.getProperty("NAME_1");

          if (stateName === "Tamil Nadu") {
            map.data.revertStyle();
            // map.data.overrideStyle(event.feature, {
            //     fillColor: "#e8f5e9",
            //     fillOpacity: 0.3,
            //     strokeColor: "#4caf50",
            //     strokeWeight: 2,
            //     strokeOpacity: 1
            // });
          }
        });

        map.data.addListener("mouseout", function (event) {
          map.data.revertStyle();
        });

        /* ==========================
       TAMIL NADU LOCATIONS
    ========================== */
        const tamilNaduLocations = [
          {
            cus_id: "cust_id_1",
            name: "Nilamangai",
            lat: 13.0827,
            lng: 80.2707,
          },
          {
            cus_id: "cust_id_2",
            name: "Coimbatore",
            lat: 11.0168,
            lng: 76.9558,
          },
          { cus_id: "cust_id_3", name: "Madurai", lat: 9.9252, lng: 78.1198 },
          { cus_id: "cust_id_4", name: "Trichy", lat: 10.7905, lng: 78.7047 },
          { cus_id: "cust_id_5", name: "Salem", lat: 11.6643, lng: 78.146 },
          {
            cus_id: "cust_id_6",
            name: "Tirunelveli",
            lat: 8.7139,
            lng: 77.7567,
          },
          // { cus_id: "cust_id_7", name: "Erode", lat: 11.341, lng: 77.7172 },
          // { cus_id: "cust_id_8", name: "Vellore", lat: 12.9165, lng: 79.1325 },
        ];

        const bounds = new google.maps.LatLngBounds();

        // Define icons
        const normalIcon = {
          url: "assets/images/elements/radar-gif.gif",
          scaledSize: new google.maps.Size(32, 32),
          anchor: new google.maps.Point(16, 32),
        };

        const hoverIcon = {
          url: "assets/images/elements/radar-gif.gif",
          scaledSize: new google.maps.Size(42, 42),
          anchor: new google.maps.Point(21, 42),
        };

        // Declare variable to track current info window
        let currentInfoWindow = null;

        tamilNaduLocations.forEach((loc) => {
          const marker = new google.maps.Marker({
            position: loc,
            map: map,
            title: loc.name,
            visible: false,
            // icon: normalIcon,
            zIndex: 1000, // Ensure markers are above borders
          });

          // Hover effects
          marker.addListener("mouseover", () => {
            marker.setIcon(hoverIcon);
          });
          marker.addListener("click", () => {
            marker.setIcon(hoverIcon);
          });

          marker.addListener("mouseout", () => {
            marker.setIcon(normalIcon);
          });

          // Info window
          const info = new google.maps.InfoWindow({
            content: `<div style="padding: 10px;background:transparent;" data-id="${loc.cus_id}" onclick="mapClickEvent(this)" class="cust-info-box">
                        <div class="map-image">
                          <img src="assets/images/elements/radar-gif.gif" alt="" width="30px">
                        </div> 
                        <div>
                            <h5 style="margin: 0; color: #000000;">${loc.name}</h5>
                            <p style="margin: 5px 0 0 0; color: #000000;">Tamil Nadu, India</p>
                          </div>
                      </div>`,
          });

          info.open(map, marker);

          // marker.addListener("click", () => {
          //   if (currentInfoWindow) {
          //     currentInfoWindow.close();
          //   }

          //   info.open(map, marker);

          //   currentInfoWindow = info;
          // });

          // marker.addListener("click", () => {
          //     if (currentInfoWindow) {
          //         currentInfoWindow.close();
          //     }

          //     info.open(map, marker);

          //     currentInfoWindow = info;
          // });

          bounds.extend(marker.getPosition());
        });

        // Close info window when clicking on the map
        google.maps.event.addListener(map, "click", function () {
          if (currentInfoWindow) {
            currentInfoWindow.close();
            currentInfoWindow = null;
          }
        });

        /* ==========================
       AUTO-FOCUS ON TAMIL NADU
    ========================== */
        map.fitBounds(bounds);

        // Add a slight padding to the bounds
        const padding = 0.5; // degrees
        bounds.extend({
          lat: bounds.getNorthEast().lat() + padding,
          lng: bounds.getNorthEast().lng() + padding,
        });
        bounds.extend({
          lat: bounds.getSouthWest().lat() - padding,
          lng: bounds.getSouthWest().lng() - padding,
        });
        map.fitBounds(bounds);
      }