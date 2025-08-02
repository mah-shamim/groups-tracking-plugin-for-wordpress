/*
   Copyright (c) 2016-2024 MING'S IT SERVICES LTD., Ontario, Canada
   ALL RIGHTS RESERVED.
   Email: mingtl2010@gmail.com
*/

function ShowHideTabs(){jQuery("div#tab").width()>0?(jQuery("div#tab button, div#tab input, div#tab p").hide(),jQuery("div#tab").animate({width:"0px"},100),jQuery("div#tab > div.tab-toggle-button-container > i").removeClass().addClass("fas fa-angle-right")):(jQuery("div#tab").animate({width:"350px"},100),jQuery("div#tab button, div#tab input, div#tab p").show(),jQuery("div#tab > div.tab-toggle-button-container > i").removeClass().addClass("fas fa-angle-left"))}
function ShowTabs(){
    jQuery("div#tab").width(350);
    jQuery("div#tab button, div#tab input, div#tab select, div#tab p").show();
    if(!jQuery("div#tab > div.tab-toggle-button-container > i").hasClass("fas")) {
        jQuery("div#tab > div.tab-toggle-button-container > i").addClass("fas");
    }
    if(jQuery("div#tab > div.tab-toggle-button-container > i").hasClass("fa-angle-right")) {
        jQuery("div#tab > div.tab-toggle-button-container > i").removeClass("fa-angle-right");
    }
    if(!jQuery("div#tab > div.tab-toggle-button-container > i").hasClass("fa-angle-left")) {
        jQuery("div#tab > div.tab-toggle-button-container > i").addClass("fa-angle-left");
    }
}
function HideTabs(){
    jQuery("div#tab").width(0);
    jQuery("div#tab button, div#tab input, div#tab p").hide();
    if(!jQuery("div#tab > div.tab-toggle-button-container > i").hasClass("fas")) {
        jQuery("div#tab > div.tab-toggle-button-container > i").addClass("fas");
    }
    if(jQuery("div#tab > div.tab-toggle-button-container > i").hasClass("fa-angle-left")) {
        jQuery("div#tab > div.tab-toggle-button-container > i").removeClass("fa-angle-left");
    }
    if(!jQuery("div#tab > div.tab-toggle-button-container > i").hasClass("fa-angle-right")) {
        jQuery("div#tab > div.tab-toggle-button-container > i").addClass("fa-angle-right");
    }
}
var queryString, map = null, currentDotsQuantity = 0;
var query = window.location.search.substring(1);
const size = 200;
var colorArr1 = [[255, 0, 0],[0, 255, 0],[0, 0, 255],[255, 255, 0],[255, 0, 255],[0, 255, 255],[0, 0, 0]];
var colorArr2 = [[255, 0, 0],[0, 255, 0],[0, 0, 255],[255, 255, 0],[255, 0, 255],[0, 255, 255],[0, 0, 0]];

function createNewPulsingDot(i) {
    var index = (colorArr1.length) > 0 ? (i % (colorArr1.length)) : 0;
    // implementation of StyleImageInterface to draw a pulsing dot icon on the map
    // Search for StyleImageInterface in https://maplibre.org/maplibre-gl-js/docs/API/
    return pulsingDot = {
        width: size,
        height: size,
        data: new Uint8Array(size * size * 4),

        // get rendering context for the map canvas when layer is added to the map
        onAdd () {
            const canvas = document.createElement('canvas');
            canvas.width = this.width;
            canvas.height = this.height;
            //canvas.style.opacity = "0.4"; 
            this.context = canvas.getContext('2d');
        },

        // called once before every frame where the icon will be used
        render () {
            const duration = 1000;
            const t = (performance.now() % duration) / duration;

            const radius = (size / 2) * 0.3;
            const outerRadius = (size / 2) * 0.7 * t + radius;
            const context = this.context;

            // draw outer circle
            context.clearRect(0, 0, this.width, this.height);
            context.beginPath();
            context.arc(
                this.width / 2,
                this.height / 2,
                outerRadius,
                0,
                Math.PI * 2
            );
            context.fillStyle = `rgba(${colorArr1[index][0]}, ${colorArr1[index][1]}, ${colorArr1[index][2]},${1 - t})`;
            context.fill();

            // draw inner circle
            context.beginPath();
            context.arc(
                this.width / 2,
                this.height / 2,
                radius,
                0,
                Math.PI * 2
            );
            context.fillStyle = 'rgba(${colorArr2[index][0]}, ${colorArr2[index][1]}, ${colorArr2[index][2]}, 1)';
            context.strokeStyle = 'white';
            context.lineWidth = 2 + 4 * (1 - t);
            context.fill();
            context.stroke();

            // update this image's data with data from the canvas
            this.data = context.getImageData(
                0,
                0,
                this.width,
                this.height
            ).data;

            // continuously repaint the map, resulting in the smooth animation of the dot
            map.triggerRepaint();

            // return `true` to let the map know that the image was updated
            return true;
        }
    };
}
    
function parse_query_string(query) {
  var vars = query.split("&");
  var query_string = {};
  for (var i = 0; i < vars.length; i++) {
    var pair = vars[i].split("=");
    var key = decodeURIComponent(pair.shift());
    var value = decodeURIComponent(pair.join("="));
    if(key === 'id') {
        value = value.replace(/\s/g, '').replace(/[^0-9]/g, '');
    }
    if(key === 'zoom') {
        value = value.replace(/\s/g, '').replace(/[^0-9]/g, '');
    }
    // If first entry with this name
    if (typeof query_string[key] === "undefined") {
      query_string[key] = value;
      // If second entry with this name
    } else if (typeof query_string[key] === "string") {
      var arr = [query_string[key], value];
      query_string[key] = arr;
      // If third or later entry with this name
    } else {
      query_string[key].push(value);
    }
  }
  return query_string;
}

function getMapCenter(dataObj) {
    //if empty, default is NYC
    //longitude min max: -180, 180; latitude min max : -90, 90
    var minLong = -180;
    var maxLong = 180;
    var minLat = -90;
    var maxLat = 90;
    var counter = 0;
    //console.log( "at 149, dataObj: " + JSON.stringify(dataObj));
    //["john"=>"12.005974_38.712776", "tom"=>"16.802539,_39.315278"]
    for (let key in dataObj) {
        var valueStr = dataObj[key];
        //console.log( "at 153, key: " + key + ", value: " + valueStr );
        const value = valueStr.split("_");
        var currentLong = parseFloat(value[0]);
        var currentLat = parseFloat(value[1]);

        if(currentLong >= -180 && currentLong <= 180 && currentLat >= -90 && currentLat <= 90) {
            if (counter == 0) {
                minLong = currentLong;
                maxLong = currentLong;
                minLat = currentLat;
                maxLat = currentLat;
            }

            if(currentLong < minLong) {
                minLong = currentLong;
            }
            if(currentLong > maxLong) {
                maxLong = currentLong;
            }

            if(currentLat < minLat) {
                minLat = currentLat;
            }
            if(currentLat > maxLat) {
                maxLat = currentLat;
            }
        }
        counter++;
    }
    var averageLong = (minLong + maxLong) / 2;
    var averageLat = (minLat + maxLat) / 2;
    return [averageLong, averageLat];
}

jQuery(document).ready(function(){
    if(jQuery('header#site-header').length > 0) {
        jQuery('header#site-header').hide();
    }
    jQuery('button#closetab').click(function(){HideTabs();}); 
    jQuery('div#tabtogglebutton').click(function(){ShowHideTabs();}); 

    //You could access location.search, which would give you from the ? character on to 
    //the end of the URL or the start of the fragment identifier (#foo), whichever comes first.
    var query = window.location.search.substring(1);
    queryString = parse_query_string(query);
    var myid = queryString.id;
    var myzoom = queryString.zoom;
    var myrefreshmapfrequency = queryString.refreshmapfrequency;

    //if URL has id or name, put the value into the input textbox
    if(Object.keys(queryString).length > 0) {
        if(typeof myid !== "undefined" && myid !== '') {
            jQuery('#myid').val(myid);
        }
        if(typeof myzoom !== "undefined" && myzoom !== '') {
            jQuery('#clustermaxzoom').val(myzoom);
        }
        if(typeof myrefreshmapfrequency !== "undefined" && myrefreshmapfrequency !== '') {
            jQuery('#refreshmapfrequency').val(myrefreshmapfrequency);
        }
    }

    if(typeof myid === "undefined" || myid === '') {
        return jQuery('#myid').val("-1");ShowTabs();
    }
});