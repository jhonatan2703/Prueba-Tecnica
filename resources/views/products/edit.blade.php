<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto</title>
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
            max-width: 800px;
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
            max-width: 800px;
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
        }

        .current-image {
            margin-bottom: 20px;
        }

        .current-image img {
            max-width: 200px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .current-image p {
            margin-top: 8px;
            font-size: 0.85rem;
            color: #999;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #555;
        }

        .form-group label .required {
            color: #e74c3c;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .form-group input[type="file"] {
            padding: 10px;
            background: #f8f9fa;
        }

        .form-group .hint {
            font-size: 0.85rem;
            color: #999;
            margin-top: 5px;
        }

        .form-group .error {
            color: #e74c3c;
            font-size: 0.85rem;
            margin-top: 5px;
        }

        .price-preview {
            background: #e8f5e9;
            padding: 15px;
            border-radius: 5px;
            margin-top: 10px;
        }

        .price-preview strong {
            color: #27ae60;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            text-decoration: none;
            transition: all 0.3s ease;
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

        .alert {
            padding: 12px 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-error ul {
            margin: 0;
            padding-left: 20px;
        }

        footer {
            text-align: center;
            padding: 20px;
            margin-top: 40px;
            color: #999;
            font-size: 0.85rem;
        }

        @media (max-width: 768px) {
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
        <h1>Editar Producto</h1>
        <a href="{{ route('products.index') }}">← Volver al listado</a>
    </div>
</header>

<div class="container">
    <div class="card">
        <h2>Modificar Información</h2>

        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">
                    Nombre del Producto <span class="required">*</span>
                </label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       value="{{ old('name', $product->name) }}" 
                       placeholder="Ej: Laptop Dell Inspiron 15"
                       required
                       maxlength="255">
                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Descripción</label>
                <textarea id="description" 
                          name="description" 
                          placeholder="Descripción opcional del producto...">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="cost">
                    Costo del Producto ($) <span class="required">*</span>
                </label>
                <input type="number" 
                       id="cost" 
                       name="cost" 
                       value="{{ old('cost', $product->cost) }}" 
                       placeholder="0.00"
                       step="0.01"
                       min="0"
                       required>
                @error('cost')
                    <p class="error">{{ $message }}</p>
                @enderror
                <p class="hint">El precio de venta se calculará automáticamente con un margen del 30%</p>
                
                <div class="price-preview" id="pricePreview">
                    Precio de venta actual: <strong>${{ number_format($product->price, 2) }}</strong>
                    <br>
                    Nuevo precio estimado: <strong id="previewPrice">$0.00</strong>
                </div>
            </div>

            <div class="form-group">
                <label>Imagen Actual</label>
                <div class="current-image">
                    <img src="{{ asset('storage/' . $product->image) }}" 
                         alt="{{ $product->name }}"
                         onerror="this.src='https://via.placeholder.com/200?text=No+Image'">
                    <p>Imagen actual del producto</p>
                </div>
            </div>

            <div class="form-group">
                <label for="image">Nueva Imagen (opcional)</label>
                <input type="file" 
                       id="image" 
                       name="image" 
                       accept="image/*">
                @error('image')
                    <p class="error">{{ $message }}</p>
                @enderror
                <p class="hint">Deje vacío para mantener la imagen actual. Formatos: JPEG, PNG, JPG, GIF, WebP (Máx. 2MB)</p>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Actualizar Producto
                </button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<footer>
    © {{ date('Y') }} Sistema de Gestión de Productos - Todos los derechos reservados
</footer>

<script>
    // Calcular precio de venta en tiempo real
    const costInput = document.getElementById('cost');
    const previewPrice = document.getElementById('previewPrice');
    const margin = 0.30;

    // Calcular precio inicial
    function updatePrice() {
        const cost = parseFloat(costInput.value) || 0;
        if (cost > 0) {
            const price = cost + (cost * margin);
            previewPrice.textContent = '$' + price.toFixed(2);
        } else {
            previewPrice.textContent = '$0.00';
        }
    }

    costInput.addEventListener('input', updatePrice);
    updatePrice(); // Calcular precio inicial
</script>

</body>
</html>