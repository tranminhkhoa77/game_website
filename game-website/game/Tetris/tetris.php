<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Wood Block Puzzle</title>
    <style>
        #top-controls {
            display: flex;
            justify-content: flex-start;
            align-items: center;
            margin-bottom: 10px;
        }

        #homeButton {
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
        }

        #homeButton svg {
            width: 40px;
            height: 40px;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background: url('backgroup.jpg') no-repeat center center fixed;
            background-size: cover;
        }

        #gameBoard {
            display: grid;
            grid-template-columns: repeat(10, 40px);
            grid-template-rows: repeat(20, 40px);
            gap: 2px;
            padding: 10px;
            background: #8b5a2b;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.6);
        }

        .cell {
            width: 40px;
            height: 40px;
            background: #5c4033;
            border-radius: 6px;
            box-shadow: inset 0 0 5px rgba(0, 0, 0, 0.5);
        }

        .active,
        .taken {
            background: url('ca606796-3f71-4bb0-a12f-7b4243b4c977.png') center center / cover
                no-repeat;
            box-shadow: inset 0 0 5px rgba(255, 255, 255, 0.4);
        }

        /* Style cho nút PLAY */
        #startButton {
            background-color: #f0e68c;
            /* Light Goldenrod Yellow */
            border: 2px solid #d2b48c;
            /* Tan */
            border-radius: 10px;
            padding: 10px 20px;
            font-size: 24px;
            color: #6495ed;
            /* Cornflower Blue */
            font-weight: bold;
            cursor: pointer;
            /* Thêm các thuộc tính vị trí để căn giữa */
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        /* Style cho hiển thị điểm */
        #score {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 20px;
            color: white;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div id="top-controls">
        <button id="homeButton">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M10 20v-6h4v6h5v-8h3L12 3L2 12h3v8h5z" fill="#d2b48c" />
                <path d="M2 12h3v8h5v-6h4v6h5v-8h3L12 3z" fill="#5c4033" />
            </svg>
        </button>
    </div>

    <div id="gameBoard">
        <?php
        for ($i = 0; $i < 200; $i++) {
            echo '<div class="cell"></div>';
        }
        ?>
        <button id="startButton">PLAY</button>
    </div>

    <div id="score">Score: 0</div>

    <script>
        const board = document.querySelectorAll('.cell');
        const width = 10;
        let currentPosition = 4;
        let currentRotation = 0;
        let score = 0;
        const scoreDisplay = document.getElementById('score');

        const tetrominoes = [
            // I
            [
                [0, width, width * 2, width * 3],
                [0, 1, 2, 3],
            ],
            // O
            [
                [0, 1, width, width + 1],
            ],
            // T
            [
                [1, width, width + 1, width + 2],
                [1, width + 1, width + 2, width * 2 + 1],
                [width, width + 1, width + 2, width * 2 + 1],
                [1, width, width + 1, width * 2 + 1]
            ],
            // L
            [
                [0, width, width * 2, width * 2 + 1],
                [width, width + 1, width + 2, width * 2],
                [0, 1, width + 1, width * 2 + 1],
                [width, width * 2, width * 2 + 1, width * 2 + 2]
            ],
            // J
            [
                [1, width + 1, width * 2 + 1, width * 2],
                [width, width + 1, width + 2, width * 2 + 2],
                [0, 1, width + 1, width * 2 + 1],
                [width, width * 2, width * 2 + 1, width * 2 + 2]
            ],
            // S
            [
                [width + 1, width + 2, width * 2, width * 2 + 1],
                [0, width, width + 1, width * 2 + 1]
            ],
            // Z
            [
                [width, width + 1, width * 2 + 1, width * 2 + 2],
                [1, width, width + 1, width * 2]
            ]
        ];

        let random = Math.floor(Math.random() * tetrominoes.length);
        let currentTetromino = tetrominoes[random][0];
        let gameInterval;

        function draw() {
            currentTetromino.forEach(index => {
                if (board[currentPosition + index]) {
                    board[currentPosition + index].classList.add('active');
                }
            });
        }

        function undraw() {
            currentTetromino.forEach(index => {
                if (board[currentPosition + index]) {
                    board[currentPosition + index].classList.remove('active');
                }
            });
        }

        function moveDown() {
            undraw();
            currentPosition += width;
            draw();
            freeze();
        }

        function freeze() {
            if (currentTetromino.some(index =>
                board[currentPosition + index + width]?.classList.contains('taken') ||
                currentPosition + index + width >= width * 20
            )) {
                currentTetromino.forEach(index =>
                    board[currentPosition + index]?.classList.add('taken')
                );
                checkAndClearRows();
                newTetromino();
            }
        }

        function newTetromino() {
            random = Math.floor(Math.random() * tetrominoes.length);
            currentRotation = 0;
            currentTetromino = tetrominoes[random][currentRotation];
            currentPosition = 4;
        }

        function moveLeft() {
            undraw();
            const isAtLeftEdge = currentTetromino.some(index => (currentPosition + index) % width === 0);
            if (!isAtLeftEdge) currentPosition -= 1;
            if (isTouching()) currentPosition += 1;
            draw();
        }

        function moveRight() {
            undraw();
            const isAtRightEdge = currentTetromino.some(index => (currentPosition + index) % width === width - 1);
            if (!isAtRightEdge) currentPosition += 1;
            if (isTouching()) currentPosition -= 1;
            draw();
        }

        function isTouching() {
            return currentTetromino.some(index => {
                return board[currentPosition + index]?.classList.contains('taken');
            });
        }

        function control(e) {
            if (e.keyCode === 37) moveLeft();
            else if (e.keyCode === 39) moveRight();
            else if (e.keyCode === 40) moveDown();
            else if (e.keyCode === 38) rotate();
        }

        function rotate() {
            undraw();
            const nextRotation = (currentRotation + 1) % tetrominoes[random].length;
            const nextTetromino = tetrominoes[random][nextRotation];

            // Kiểm tra va chạm khi xoay
            if (!nextTetromino.some(index => board[currentPosition + index]?.classList.contains('taken'))) {
                currentRotation = nextRotation;
                currentTetromino = nextTetromino;
            }
            draw();
        }

        const homeButton = document.getElementById('homeButton');
        const startButton = document.getElementById('startButton');

        homeButton.addEventListener('click', () => {
            window.location.href = 'index.html';
        });

        startButton.addEventListener('click', () => {
            if (!gameInterval) {
                draw();
                gameInterval = setInterval(moveDown, 800);
                startButton.style.display = 'none';
            }
        });

        function checkAndClearRows() {
            let rowsCleared = 0;
            for (let y = 0; y < 20; y++) {
                let row = [];
                for (let x = 0; x < 10; x++) {
                    if (board[y * width + x].classList.contains('taken')) {
                        row.push(board[y * width + x]);
                    }
                }
                if (row.length === 10) {
                    rowsCleared++;
                    row.forEach(cell => {
                        cell.classList.remove('taken');
                        cell.classList.remove('active');
                    });

                    // Rơi các khối phía trên xuống
                    for (let i = y - 1; i >= 0; i--) {
                        for (let j = 0; j < 10; j++) {
                            if (board[i * width + j].classList.contains('taken')) {
                                board[(i + 1) * width + j].classList.add('taken');
                                board[i * width + j].classList.remove('taken');
                            }
                        }
                    }
                }
            }

            if (rowsCleared > 0) {
                score += rowsCleared;
                scoreDisplay.textContent = 'Score: ' + score;
            }
        }

        document.addEventListener('keydown', control);
    </script>

</body>

</html>