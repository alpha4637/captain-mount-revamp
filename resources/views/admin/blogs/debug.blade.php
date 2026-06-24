<div style="background:#ffe;padding:1em;margin-bottom:1em;">
    <strong>Debug Info:</strong><br>
    <b>Image Path:</b> {{ $imagePath }}<br>
    <b>Image URL:</b> <a href="{{ $imageUrl }}" target="_blank">{{ $imageUrl }}</a><br>
    <b>File Exists:</b> {{ $fileExists ? 'Yes' : 'No' }}<br>
    @if($imageUrl)
        <img src="{{ $imageUrl }}" alt="Debug Image" style="max-width:200px;max-height:200px;">
    @endif
</div>
