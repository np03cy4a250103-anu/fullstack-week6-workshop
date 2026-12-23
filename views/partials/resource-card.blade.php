<article class="resource-card">
    @if (!empty($resource['ThumbnailFile']))
        <img src="uploads/{{ rawurlencode($resource['ThumbnailFile']) }}"
             alt="{{ $resource['Title'] }}">
    @else
        <img src="https://placehold.co/400x250/243b64/ffffff?text={{ rawurlencode($resource['Title']) }}"
             alt="{{ $resource['Title'] }}">
    @endif

    <h3>{{ $resource['Title'] }}</h3>
    <p><strong>Type:</strong> {{ $resource['ResourceType'] }}</p>
    <p><strong>Course:</strong> {{ $resource['CourseName'] }}</p>

    <div class="card-actions">
        <a href="edit.php?id={{ (int) $resource['ResourceID'] }}">Edit</a>
        <a href="delete.php?id={{ (int) $resource['ResourceID'] }}" class="delete-link">Delete</a>
    </div>
</article>