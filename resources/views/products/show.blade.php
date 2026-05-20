<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - Detalles</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            color: #333;
        }

        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .header-content {
            max-width: 900px;
            margin: 0 auto;
        }

        .header-content h1 {
            font-size: 1.5rem;
        }

        .header-content a {
            color: white;
            text-decoration: none;
            font-size: 0.9rem;
            margin-top: 10px;
            display: inline-block;
        }

        .header-content a:hover {
            text-decoration: underline;
        }

        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .card h2 {
            color: #444;
            margin-bottom: 25px;
            font-size: 1.3rem;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .product-detail {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 30px;
            align-items: start;
        }

        .product-image {
            text-align: center;
        }

        .product-image img {
            max-width: 100%;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .product-info h3 {
            color: #333;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        .product-info .description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .product-info .description p {
            margin-bottom: 10px;
        }

        .price-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .price-row:last-child {
            border-bottom: none;
        }

        .price-row .label {
            color: #666;
            font-weight: 500;
        }

        .price-row .value {
            font-weight: 600;
        }

        .price-row .value.cost {
            color: #7f8c8d;
        }

        .price-row .value.price {
            color: #27ae60;
            font-size: 1.2rem;
        }

        .margin-badge {
            display: inline-block;
            background: #e8f5e9;
            color: #27ae60;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            margin-left: 10px;
        }

        .meta-info {
            font-size: 0.85rem;
            color: #999;
            margin-top: 20px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 2px solid #f0f0f0;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .btn-primary {
            background: #667eea;
            color: white;
        }

        .btn-primary:hover {
            background: #5a6fd6;
        }

        .btn-secondary {
            background: #95a5a6;
            color: white;
        }

        .btn-secondary:hover {
            background: #7f8c8d;
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
        }

        .btn-danger:hover {
            background: #c0392b;
        }

        footer {
            text-align: center;
            padding: 20px;
            margin-top: 40px;
            color: #999;
            font-size: 0.85rem;
        }

        @media (max-width: 768px) {
            .product-detail {
                grid-template-columns: 1fr;
            }

            .product-image {
                max-width: 300px;
                margin: 0 auto;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>

<header>
    <div class="header-content">
        <h1> Detalles del Producto</h1>
        <a href="{{ route('products.index') }}">← Volver al listado</a>
    </div>
</header>

<div class="container">
    <div class="card">
        <h2>Información Detallada</h2>

        <div class="product-detail">
            <div class="product-image">
                <img src="{{ asset('storage/' . $product->image) }}" 
                     alt="{{ $product->name }}"
                     onerror="this.src='https://via.placeholder.com/300?text=No+Image'">
            </div>

            <div class="product-info">
                <h3>{{ $product->name }}</h3>

                <div class="description">
                    @if($product->description)
                        <p>{{ $product->description }}</p>
                    @else
                        <p><em>Sin descripción</em></p>
                    @endif
                </div>

                <div class="price-section">
                    <div class="price-row">
                        <span class="label">Costo del Producto:</span>
                        <span class="value cost">${{ number_format($product->cost, 2) }}</span>
                    </div>
                    <div class="price-row">
                        <span class="label">Precio de Venta:</span>
                        <span class="value price">
                            ${{ number_format($product->price, 2) }}
                            <span class="margin-badge">+30% margen</span>
                        </span>
                    </div>
                    <div class="price-row">
                        <span class="label">Ganancia Estimada:</span>
                        <span class="value price">${{ number_format($product->price - $product->cost, 2) }}</span>
                    </div>
                </div>

                <div class="meta-info">
                    <p>📅 Creado: {{ $product->created_at->format('d/m/Y H:i') }}</p>
                    <p>🔄 Última actualización: {{ $product->updated_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('products.edit', $product) }}" class="btn btn-primary">
                ✏️ Editar Producto
            </a>
            <form action="{{ route('products.destroy', $product) }}" 
                  method="POST" 
                  style="display:inline;"
                  onsubmit="return confirm('¿Estás seguro de eliminar este producto?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    🗑️ Eliminar Producto
                </button>
            </form>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                ← Volver
            </a>
        </div>
    </div>
</div>

<footer>
    © {{ date('Y') }} Sistema de Gestión de Productos - Todos los derechos reservados
</footer>

</body>
</html>