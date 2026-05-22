<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Center 171 Checkers - PayPal GraphQL</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
    <style>
        :root {
            --primary-dark: #050714;
            --secondary-dark: #0a0e24;
            --card-bg: #111936;
            --card-header: #162048;
            --accent-color: #4e54c8;
            --success: #00c853;
            --danger: #ff1744;
            --warning: #ffab00;
            --info: #00b0ff;
            --text-primary: #e0e0e0;
            --text-secondary: #9e9e9e;
            --border-color: rgba(255, 255, 255, 0.1);
            --border-radius: 10px;
            --font-mono: 'Courier New', monospace;
        }
        body {
            background: var(--primary-dark);
            color: var(--text-primary);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }
        .card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }
        .card-header {
            background: var(--card-header);
            padding: 15px 20px;
            border-bottom: 1px solid var(--border-color);
            font-weight: bold;
        }
        .form-control {
            background: var(--secondary-dark);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            border-radius: 6px;
        }
        .form-control:focus {
            background: var(--secondary-dark);
            color: white;
            border-color: var(--accent-color);
            box-shadow: 0 0 5px var(--accent-color);
        }
        .btn {
            border-radius: 6px;
            margin: 0 2px;
        }
        .btn-success { background: var(--success); border: none; }
        .btn-warning { background: var(--warning); color: #000; }
        .btn-danger { background: var(--danger); }
        .btn-secondary { background: #6c757d; }
        .results-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        .results-table th, .results-table td {
            padding: 8px 10px;
            border-bottom: 1px solid var(--border-color);
            text-align: left;
            vertical-align: top;
        }
        .results-table th {
            background: var(--card-header);
            font-weight: 600;
        }
        .status-indicator {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 6px;
        }
        .status-indicator.success { background: var(--success); box-shadow: 0 0 5px var(--success); }
        .status-indicator.danger { background: var(--danger); }
        .status-indicator.warning { background: var(--warning); }
        .nav-tabs .nav-link {
            color: var(--text-secondary);
            border: none;
            background: transparent;
        }
        .nav-tabs .nav-link.active {
            color: var(--accent-color);
            border-bottom: 2px solid var(--accent-color);
        }
        .tab-content { margin-top: 15px; }
        .modal-backdrop {
            position: fixed;
            top:0; left:0; width:100%; height:100%;
            background: rgba(0,0,0,0.8);
            z-index: 1050;
            display: none;
            align-items: center;
            justify-content: center;
        }
        .modal-backdrop.show { display: flex; }
        .modal-dialog {
            background: var(--card-bg);
            width: 90%;
            max-width: 700px;
            border-radius: var(--border-radius);
            border: 1px solid var(--border-color);
        }
        .modal-body {
            padding: 15px;
            max-height: 60vh;
            overflow-y: auto;
        }
        .result-item {
            padding: 5px 0;
            border-bottom: 1px solid var(--border-color);
            font-family: var(--font-mono);
            font-size: 12px;
            word-break: break-all;
        }
        .stats-box {
            background: var(--card-header);
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 15px;
        }
        .stats-box span { font-size: 1.5rem; font-weight: bold; margin-right: 20px; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-shield-alt"></i> Checker 171 Center - PayPal GraphQL</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-7">
                    <div class="form-group">
                        <label><i class="fas fa-list"></i> Lista de cartões (um por linha)</label>
                        <textarea id="lista_cartoes" class="form-control" rows="8" placeholder="4111111111111111|12|2028|123"></textarea>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="form-group">
                        <label><i class="fas fa-tachometer-alt"></i> Configurações</label>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Delay entre cartões (ms)</span>
                            </div>
                            <input type="number" id="delay_ms" class="form-control" value="5000" step="500" min="2000">
                        </div>
                        <div class="alert alert-info py-2">
                            <i class="fas fa-info-circle"></i> Resultados são salvos automaticamente em:<br>
                            <code>hits/approved_cards.txt</code> · <code>declined/declined_cards.txt</code> · <code>errors/error_cards.txt</code>
                        </div>
                    </div>
                </div>
            </div>
            <div class="stats-box" id="stats-panel">
                <span>📊 Total: <span id="stat-total">0</span></span>
                <span style="color: var(--success);">✅ Aprovados: <span id="stat-approved">0</span></span>
                <span style="color: var(--danger);">❌ Reprovados: <span id="stat-declined">0</span></span>
                <span style="color: var(--warning);">⚠️ Erros: <span id="stat-errors">0</span></span>
            </div>
            <div class="btn-group mb-3">
                <button class="btn btn-success" id="chk-start"><i class="fas fa-play"></i> Iniciar</button>
                <button class="btn btn-warning" id="chk-pause" disabled><i class="fas fa-pause"></i> Pausar</button>
                <button class="btn btn-danger" id="chk-stop" disabled><i class="fas fa-stop"></i> Parar</button>
                <button class="btn btn-secondary" id="chk-clean"><i class="fas fa-trash-alt"></i> Limpar</button>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4>Resultados em tempo real</h4>
        </div>
        <div class="card-body">
            <ul class="nav nav-tabs" id="resultTabs">
                <li class="nav-item"><a class="nav-link active" data-tab="all" href="#">Todos</a></li>
                <li class="nav-item"><a class="nav-link" data-tab="lives" href="#">Aprovados</a></li>
                <li class="nav-item"><a class="nav-link" data-tab="dies" href="#">Reprovados</a></li>
                <li class="nav-item"><a class="nav-link" data-tab="errors" href="#">Erros</a></li>
            </ul>
            <div class="tab-content">
                <div id="tab-all" class="tab-pane active">
                    <table class="results-table"><thead><tr><th>Status</th><th>Cartão</th><th>Resposta</th><th>Tempo</th></tr></thead><tbody id="results-all-body"><tr><td colspan="4">Nenhum resultado ainda</td></tr></tbody></table>
                </div>
                <div id="tab-lives" class="tab-pane">
                    <table class="results-table"><thead><tr><th>Cartão</th><th>Resposta</th><th>Tempo</th></tr></thead><tbody id="results-lives-body"><tr><td colspan="3">Nenhum aprovado ainda</td></tr></tbody></table>
                </div>
                <div id="tab-dies" class="tab-pane">
                    <table class="results-table"><thead><tr><th>Cartão</th><th>Resposta</th><th>Tempo</th></tr></thead><tbody id="results-dies-body"><tr><td colspan="3">Nenhum reprovado ainda</td></tr></tbody></table>
                </div>
                <div id="tab-errors" class="tab-pane">
                    <table class="results-table"><thead><tr><th>Cartão</th><th>Erro</th><th>Tempo</th></tr></thead><tbody id="results-errors-body"><tr><td colspan="3">Nenhum erro ainda</td></tr></tbody></table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<script>
var audio = new Audio('live.mp3');
var stopped = true, paused = true;
var total = 0, approved = 0, declined = 0, errors = 0;
var queue = [];
var currentDelay = 5000;
var startTime = null;

function updateStats() {
    $('#stat-total').text(total);
    $('#stat-approved').text(approved);
    $('#stat-declined').text(declined);
    $('#stat-errors').text(errors);
}

function formatElapsed(start) {
    if (!start) return '--:--';
    var sec = Math.floor((Date.now() - start) / 1000);
    var m = Math.floor(sec / 60);
    var s = sec % 60;
    return (m<10?'0'+m:m)+':'+(s<10?'0'+s:s);
}

function addResult(type, card, response, elapsed) {
    var statusHtml = '';
    if (type === 'lives') statusHtml = '<span class="status-indicator success"></span> Aprovado';
    else if (type === 'dies') statusHtml = '<span class="status-indicator danger"></span> Reprovado';
    else statusHtml = '<span class="status-indicator warning"></span> Erro';

    var allRow = `<tr><td>${statusHtml}</td><td>${card}</td><td>${response.substring(0,120)}</td><td>${elapsed}</td></tr>`;
    var specificRow = `<tr><td>${card}</td><td>${response.substring(0,120)}</td><td>${elapsed}</td></tr>`;

    if ($('#results-all-body tr td[colspan]').length) $('#results-all-body').empty();
    if ($(`#results-${type}-body tr td[colspan]`).length) $(`#results-${type}-body`).empty();

    $('#results-all-body').prepend(allRow);
    $(`#results-${type}-body`).prepend(specificRow);
}

function clearResults() {
    $('#results-all-body, #results-lives-body, #results-dies-body, #results-errors-body').html('<tr><td colspan="4">Nenhum resultado ainda</td></tr>');
    approved = declined = errors = 0;
    updateStats();
}

function saveResultOnServer(card, result_type, response_msg) {
    $.ajax({
        url: 'save_result.php',
        type: 'POST',
        data: { card: card, type: result_type, message: response_msg },
        async: true
    });
}

function testCard(card, delayMs, onComplete) {
    if (stopped || paused) { if(onComplete) onComplete(); return false; }
    var itemStart = Date.now();
    $.ajax({
        url: 'api.php',
        type: 'GET',
        data: { lista: card },
        timeout: 60000,
        success: function(resp) {
            if (stopped || paused) return;
            var elapsed = formatElapsed(itemStart);
            if (resp.includes('✅ Aprovada') || resp.includes('Aprovada')) {
                approved++;
                addResult('lives', card, resp, elapsed);
                toastr.success('✅ Aprovada: '+card);
                if (audio) audio.play();
                saveResultOnServer(card, 'approved', resp);
            } else if (resp.includes('❌ Reprovada') || resp.includes('Reprovada')) {
                declined++;
                addResult('dies', card, resp, elapsed);
                toastr.error('❌ Reprovada: '+card);
                saveResultOnServer(card, 'declined', resp);
            } else {
                errors++;
                addResult('errors', card, resp, elapsed);
                toastr.warning('⚠️ Erro: '+card);
                saveResultOnServer(card, 'error', resp);
            }
            updateStats();
            if (onComplete) setTimeout(onComplete, delayMs);
        },
        error: function(xhr, status, err) {
            if (stopped || paused) return;
            var elapsed = formatElapsed(itemStart);
            var errMsg = (status === 'timeout') ? 'Timeout (60s)' : (xhr.statusText || status);
            errors++;
            addResult('errors', card, errMsg, elapsed);
            toastr.error(`⏱️ Falha: ${card} - ${errMsg}`);
            saveResultOnServer(card, 'error', errMsg);
            updateStats();
            if (onComplete) setTimeout(onComplete, delayMs);
        }
    });
    return true;
}

function processQueue(delayMs) {
    if (stopped || paused || queue.length === 0) {
        if (queue.length === 0 && total > 0) {
            toastr.success(`✅ Finalizado! Total: ${total} | Aprovados: ${approved} | Reprovados: ${declined} | Erros: ${errors}`);
            $('#chk-start, #chk-clean').prop('disabled', false);
            $('#chk-stop, #chk-pause').prop('disabled', true);
            stopped = true;
        }
        return;
    }
    var nextCard = queue.shift();
    testCard(nextCard, delayMs, function() { processQueue(delayMs); });
}

$(document).ready(function() {
    toastr.options = { positionClass: "toast-top-right", timeOut: 5000, closeButton: true, progressBar: true };
    
    $('#delay_ms').on('change', function() { 
        currentDelay = parseInt($(this).val()) || 5000;
        if(currentDelay < 2000) { $(this).val(2000); currentDelay = 2000; }
    });
    
    $('#chk-start').click(function() {
        var raw = $('#lista_cartoes').val().trim();
        if (!raw) { toastr.warning('Insira cartões'); return; }
        var lines = raw.split('\n');
        var cards = [];
        for (var l of lines) {
            var clean = l.replace(/[ \-\/]+/g, '|').trim();
            var parts = clean.split('|');
            if (parts.length >= 4) {
                var cc = parts[0].replace(/\D/g,'');
                var mes = parts[1].replace(/\D/g,'');
                var ano = parts[2].replace(/\D/g,'');
                var cvv = parts[3].replace(/\D/g,'');
                if (cc.length>=13 && mes.length>=1 && ano.length>=1 && cvv.length>=3) {
                    if (ano.length===2) ano = '20'+ano;
                    if (mes.length===1) mes = '0'+mes;
                    cards.push(`${cc}|${mes}|${ano}|${cvv}`);
                }
            }
        }
        if (cards.length === 0) { toastr.warning('Nenhum cartão válido'); return; }
        total = cards.length;
        approved = declined = errors = 0;
        stopped = false;
        paused = false;
        queue = [...cards];
        updateStats();
        clearResults();
        startTime = Date.now();
        $('#chk-start, #chk-clean').prop('disabled', true);
        $('#chk-stop, #chk-pause').prop('disabled', false);
        toastr.info(`🚀 Iniciando com ${total} cartões, delay ${currentDelay}ms`);
        processQueue(currentDelay);
    });
    
    $('#chk-pause').click(function() {
        paused = true;
        $('#chk-start').prop('disabled', false);
        $('#chk-pause').prop('disabled', true);
        toastr.info('⏸ Pausado');
    });
    
    $('#chk-stop').click(function() {
        stopped = true;
        $('#chk-start, #chk-clean').prop('disabled', false);
        $('#chk-stop, #chk-pause').prop('disabled', true);
        toastr.info('⏹ Parado');
    });
    
    $('#chk-clean').click(function() {
        stopped = true;
        $('#lista_cartoes').val('');
        clearResults();
        $('#chk-start, #chk-clean').prop('disabled', false);
        $('#chk-stop, #chk-pause').prop('disabled', true);
        toastr.info('🧹 Limpo');
    });
    
    $('[data-tab]').click(function(e) {
        e.preventDefault();
        var tab = $(this).data('tab');
        $('.nav-link').removeClass('active');
        $(this).addClass('active');
        $('.tab-pane').removeClass('active');
        $('#tab-'+tab).addClass('active');
    });
});
</script>
</body>
</html>