{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach ($pages as $loc)
    <url><loc>{{ $loc }}</loc></url>
@endforeach
@foreach ($posts as $post)
    <url><loc>{{ route('blog.show', $post->slug) }}</loc><lastmod>{{ $post->updated_at->toDateString() }}</lastmod></url>
@endforeach
</urlset>
