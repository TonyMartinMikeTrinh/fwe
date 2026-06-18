<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tic-Tac-Toe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .game-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 1.5rem;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
        }

        h1 {
            font-size: 2.5rem;
            font-weight: 800;
            letter-spacing: 3px;
            background: linear-gradient(90deg, #e94560, #0f3460);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        #status {
            font-size: 1.1rem;
            font-weight: 600;
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #f0f0f0;
            transition: all 0.3s ease;
            min-height: 2.6rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .score-box {
            border-radius: 1rem;
            padding: 0.75rem 1.5rem;
            font-weight: 700;
            font-size: 1.4rem;
            min-width: 80px;
            transition: transform 0.2s;
        }
        .score-box:hover { transform: scale(1.05); }
        .score-x  { background: rgba(233, 69, 96, 0.2);  border: 2px solid #e94560; color: #e94560; }
        .score-o  { background: rgba(72, 199, 142, 0.2); border: 2px solid #48c78e; color: #48c78e; }
        .score-label { font-size: 0.7rem; font-weight: 600; letter-spacing: 2px; opacity: 0.7; margin-bottom: 2px; }

        .board {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            max-width: 360px;
            margin: 0 auto;
        }

        .cell {
            aspect-ratio: 1 / 1;
            background: rgba(255, 255, 255, 0.07);
            border: 2px solid rgba(255, 255, 255, 0.12);
            border-radius: 1rem;
            font-size: 3rem;
            font-weight: 900;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s, transform 0.15s, border-color 0.2s;
            user-select: none;
            position: relative;
            overflow: hidden;
        }
        .cell:hover:not(.taken) {
            background: rgba(255, 255, 255, 0.14);
            border-color: rgba(255, 255, 255, 0.35);
            transform: scale(1.04);
        }
        .cell.taken { cursor: not-allowed; }
        .cell.x { color: #e94560; text-shadow: 0 0 20px rgba(233, 69, 96, 0.6); }
        .cell.o { color: #48c78e; text-shadow: 0 0 20px rgba(72, 199, 142, 0.6); }

        .cell.winner {
            background: rgba(255, 215, 0, 0.18);
            border-color: gold;
            box-shadow: 0 0 18px rgba(255, 215, 0, 0.45);
            animation: pulse 0.8s ease-in-out infinite alternate;
        }
        @keyframes pulse {
            from { box-shadow: 0 0 12px rgba(255, 215, 0, 0.4); }
            to   { box-shadow: 0 0 28px rgba(255, 215, 0, 0.85); }
        }

        .cell::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            transform: scale(0);
            opacity: 0;
            transition: transform 0.4s, opacity 0.4s;
        }
        .cell.ripple::after { transform: scale(2.5); opacity: 0; }

        #resetBtn {
            border-radius: 50px;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 0.6rem 2.5rem;
            background: linear-gradient(135deg, #e94560, #c72b45);
            border: none;
            box-shadow: 0 4px 15px rgba(233, 69, 96, 0.35);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        #resetBtn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(233, 69, 96, 0.5);
        }
        #resetBtn:active { transform: translateY(0); }

        .rounds-badge { font-size: 0.8rem; letter-spacing: 1px; opacity: 0.6; color: #f0f0f0; }

        .player-indicator {
            width: 10px; height: 10px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 6px;
            animation: blink 1s infinite;
        }
        @keyframes blink {
            0%, 100% { opacity: 1; }
            50%       { opacity: 0.3; }
        }
        .ind-x { background: #e94560; }
        .ind-o { background: #48c78e; }

        .draw-effect .cell { opacity: 0.45; filter: saturate(0.3); }
    </style>
</head>
<body>
<div class="container px-3 py-4">
    <div class="game-card p-4 p-md-5 mx-auto" style="max-width:480px;">

        <!-- Titel -->
        <h1 class="text-center mb-1">TIC TAC TOE</h1>
        <p class="text-center rounds-badge mb-4">RUNDE <span id="roundCounter">1</span></p>

        <!-- Score -->
        <div class="d-flex justify-content-center align-items-center gap-4 mb-4">
            <div class="text-center score-box score-x">
                <div class="score-label">SPIELER X</div>
                <span id="scoreX">0</span>
            </div>
            <div class="text-center" style="color: rgba(255,255,255,0.3); font-size:1.5rem;">VS</div>
            <div class="text-center score-box score-o">
                <div class="score-label">SPIELER O</div>
                <span id="scoreO">0</span>
            </div>
        </div>

        <!-- Status -->
        <div class="d-flex justify-content-center mb-4">
            <div id="status">
                <span class="player-indicator ind-x"></span>
                Spieler <strong>X</strong> ist dran
            </div>
        </div>

        <!-- Spielfeld -->
        <div class="board mb-4" id="board">
            <?php for ($i = 0; $i < 9; $i++): ?>
                <div class="cell" data-index="<?= $i ?>"></div>
            <?php endfor; ?>
        </div>

        <!-- Reset -->
        <div class="d-flex justify-content-center">
            <button class="btn btn-danger" id="resetBtn">🔄 Neues Spiel</button>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    let board         = Array(9).fill(null);
    let currentPlayer = 'X';
    let gameOver      = false;
    let scoreX        = 0;
    let scoreO        = 0;
    let round         = 1;

    const WINS = [
        [0,1,2],[3,4,5],[6,7,8],
        [0,3,6],[1,4,7],[2,5,8],
        [0,4,8],[2,4,6]
    ];

    const cells    = document.querySelectorAll('.cell');
    const statusEl = document.getElementById('status');
    const scoreXEl = document.getElementById('scoreX');
    const scoreOEl = document.getElementById('scoreO');
    const resetBtn = document.getElementById('resetBtn');
    const boardEl  = document.getElementById('board');
    const roundEl  = document.getElementById('roundCounter');

    cells.forEach(cell => {
        cell.addEventListener('click', () => {
            const idx = parseInt(cell.dataset.index);
            if (gameOver || board[idx]) return;

            board[idx] = currentPlayer;
            cell.textContent = currentPlayer;
            cell.classList.add('taken', currentPlayer.toLowerCase());

            cell.classList.remove('ripple');
            void cell.offsetWidth;
            cell.classList.add('ripple');

            const result = checkWinner();
            if (result) {
                highlightWinner(result.combo);
                if (result.player === 'X') { scoreX++; scoreXEl.textContent = scoreX; }
                else                       { scoreO++; scoreOEl.textContent = scoreO; }
                setStatus(`🏆 Spieler <strong>${result.player}</strong> gewinnt!`, true);
                gameOver = true;
            } else if (board.every(v => v)) {
                boardEl.classList.add('draw-effect');
                setStatus('🤝 Unentschieden!', true);
                gameOver = true;
            } else {
                currentPlayer = currentPlayer === 'X' ? 'O' : 'X';
                updateStatus();
            }
        });
    });

    function checkWinner() {
        for (const combo of WINS) {
            const [a, b, c] = combo;
            if (board[a] && board[a] === board[b] && board[a] === board[c]) {
                return { player: board[a], combo };
            }
        }
        return null;
    }

    function highlightWinner(combo) {
        combo.forEach(i => cells[i].classList.add('winner'));
    }

    function setStatus(html, final = false) {
        statusEl.innerHTML = html;
        if (final) {
            statusEl.style.background   = 'rgba(255,215,0,0.12)';
            statusEl.style.borderColor  = 'gold';
            statusEl.style.color        = 'gold';
        } else {
            statusEl.style.background  = '';
            statusEl.style.borderColor = '';
            statusEl.style.color       = '#f0f0f0';
        }
    }

    function updateStatus() {
        const cls = currentPlayer === 'X' ? 'ind-x' : 'ind-o';
        setStatus(`<span class="player-indicator ${cls}"></span>Spieler <strong>${currentPlayer}</strong> ist dran`);
    }

    resetBtn.addEventListener('click', () => {
        board         = Array(9).fill(null);
        gameOver      = false;
        currentPlayer = 'X';
        round++;
        roundEl.textContent = round;

        cells.forEach(cell => { cell.textContent = ''; cell.className = 'cell'; });
        boardEl.classList.remove('draw-effect');
        updateStatus();
    });
</script>
</body>
</html>
