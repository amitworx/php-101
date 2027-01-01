<h1>Our products</h1>
<ul>
@forelse ($products as $product)
  <li>{{ $product['name'] }}: {{ number_format($product['price']) }} rupees</li>
@empty
  <li>Nothing here yet.</li>
@endforelse
</ul>
