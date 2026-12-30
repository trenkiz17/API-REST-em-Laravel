<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Terras • Propriedades rurais</title>
    <link rel="stylesheet" href="{{ asset('terras.css') }}">
    <script src="{{ asset('terras.js') }}" defer></script>
</head>
<body>
<header><strong>◒ Terras</strong><span>Demonstração local</span></header>
<main>
    <section class="cover">
        <svg aria-hidden="true" viewBox="0 0 400 240" preserveAspectRatio="xMaxYMax slice">
            <circle cx="262" cy="98" r="69" fill="#e1f790"/>
            <path fill="#628968" d="M0 188Q150 30 400 213V240H0Z"/>
            <path fill="#345e4c" d="M20 240Q180 95 400 105V240Z"/>
            <path fill="#173f34" d="M0 135Q192 145 400 240H0Z"/>
            <g fill="none" stroke="#d1ed97" opacity=".65">
                @for ($i = 0; $i < 10; $i++)
                    <path d="M {{ $i * 47 }} 244 Q 130 {{ 142 + $i }} 0 135"/>
                    <path d="M {{ 126 + $i * 35 }} 245 Q 250 {{ 135 + $i * 6 }} 410 107"/>
                @endfor
            </g>
        </svg>
        <div><small>GESTÃO RURAL &nbsp; / &nbsp; VISÃO GERAL</small>
        <h1>Propriedades</h1>
        <button id="add" disabled>＋ Nova propriedade</button></div>
    </section>
    <dl>
        <div><dt>Cadastros</dt><dd id="total">—</dd></div>
        <div><dt>Área total (ha)</dt><dd id="area">—</dd></div>
        <div><dt>Tipos de solo</dt><dd id="types">—</dd></div>
    </dl>
    <div class="tools">
        <input id="search" type="search" aria-label="Buscar por nome ou localização" placeholder="Buscar por nome ou localização">
        <select id="order" aria-label="Ordenar propriedades">
            <option value="name">Nome de A a Z</option><option value="size">Maior área</option>
        </select>
        <button class="secondary" id="reload">Atualizar</button>
    </div>
    @if ($usuarios->isEmpty())
        <p>Para cadastrar, execute <code>php artisan db:seed</code> no ambiente local e recarregue a página.</p>
    @endif
    <p id="status" role="status">Carregando propriedades…</p>
    <div id="rows"></div>
    <footer>API REST · Laravel &nbsp; / &nbsp; Use apenas dados fictícios. A demonstração não exige login.</footer>
</main>
<dialog aria-labelledby="title">
    <form>
        <h2 id="title"></h2>
        <fieldset>
            <label>Nome<input name="nome" maxlength="100" required pattern=".*\S.*"></label>
            <label>Localização<input name="localizacao" maxlength="150" placeholder="Cidade, UF" required pattern=".*\S.*"></label>
            <label>Área em hectares<input name="hectares" type="number" step="0.01" min="0" max="9999999999.99" required></label>
            <label>Tipo de solo (opcional)<input name="tipo_solo" maxlength="100"></label>
            <label>Responsável<select name="usuario_id" required>
                @foreach ($usuarios as $usuario)
                    <option value="{{ $usuario->id }}">{{ $usuario->name }}</option>
                @endforeach
            </select></label>
        </fieldset>
        <p id="warning" hidden>Essa ação remove o cadastro permanentemente.</p>
        <p id="error" role="alert"></p>
        <div class="actions"><button class="secondary" id="cancel" type="button">Cancelar</button><button id="save">Salvar</button></div>
    </form>
</dialog>
</body>
</html>
