# MapWidget

For production environment, you can use the following code snippet:
```
<script src='https://geowidget.inpost.pl/inpost-geowidget.js' defer></script>
```
for development:
```
<script src="https://sandbox-easy-geowidget-sdk.easypack24.net/inpost-geowidget.js" defer></script>
```


You should load js-script:
```javascript
window.afterInPostPointSelected = function (point) {
    console.log('Select point click: ', point.name);
    closeInPostMap();
    Livewire.dispatch('point-selected', {
        type: 'inpost',
        point: point.name,
    })
}

document
    .querySelector('inpost-geowidget')
    .addEventListener('inpost.geowidget.init', (event) => {
        window.inPostGeoWidgetApi = event.detail.api;

        const selectedPoint = document.querySelector('#selectedPoint').value ?? null;
        if (selectedPoint) {
            window.inPostGeoWidgetApi.showPoint(selectedPoint);
            window.inPostGeoWidgetApi.showPointDetails(selectedPoint);
        }

    });

window.closeInPostMap = function () {
    window.dispatchEvent(new CustomEvent('close-modal', {
        detail: {id: 'inPostMap'}
    }))
}

window.openInPostMap = function () {
    window.dispatchEvent(new CustomEvent('open-modal', {
        detail: {id: 'inPostMap'}
    }))
}

```

...and place html tag:
```html
<inpost-geowidget
        class="w-screen! h-screen!"
        token="{{ config('inpost.widget') }}"
        language="pl"
        config="parcelCollect"
        onpoint="afterInPostPointSelected"
/>

```






