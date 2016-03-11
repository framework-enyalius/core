/* 
 * Copyright Error: on line 4, column 29 in Templates/Licenses/license-apache20.txt
 The string doesn't match the expected date/time format. The string to parse was: "11/03/2016". The expected format was: "MMM d, yyyy". marcio.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *      http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */

function PopUp(id) {
    this.id = id;
    this.elemento = null;
    
    /**
     * Elements that make up the popup.
     */
    this.container = document.getElementById(id);
    this.content = document.getElementById( id +'-content');
    this.closer = document.getElementById( id + '-closer');
    
    
    this.disparador = function (elemento) {
        this.elemento = elemento;

        /**
         * Add a click handler to the map to render the popup.
         */
        elemento.on('click', function (evt) {
            var coordinate = evt.coordinate;
            var hdms = ol.coordinate.toStringHDMS(ol.proj.transform(
                    coordinate, 'EPSG:3857', 'EPSG:4326'));

            content.innerHTML = '<p>You clicked here:</p><code>' + hdms +
                    '</code>';
            overlay.setPosition(coordinate);
        });

    };
    
    /**
     * 
     * @returns {String}
     */
    function generatePopUpHtml() {
        var html = 
                '    <div id="' + this.id + '" class="ol-popup">' +
                '        <a href="#" id="' + this.id + '-closer" class="ol-popup-closer"></a>' +
                '        <div id="' + this.id + '-content"></div>' +
                '    </div>';
        return html;
    }



    /**
     * Add a click handler to hide the popup.
     * @return {boolean} Don't follow the href.
     */
    closer.onclick = function () {
        overlay.setPosition(undefined);
        closer.blur();
        return false;
    };


    /**
     * Create an overlay to anchor the popup to the map.
     */
    var overlay = new ol.Overlay({
        element: container
    });


    /**
     * Create the map.
     */
    var map = new ol.Map({
        layers: [
            new ol.layer.Tile({
                source: new ol.source.TileJSON({
                    url: 'http://api.tiles.mapbox.com/v3/' +
                            'mapbox.natural-earth-hypso-bathy.jsonp',
                    crossOrigin: 'anonymous'
                })
            })
        ],
        renderer: exampleNS.getRendererFromQueryString(),
        overlays: [overlay],
        target: 'map',
        view: new ol.View({
            center: [0, 0],
            zoom: 2
        })
    });


 

}