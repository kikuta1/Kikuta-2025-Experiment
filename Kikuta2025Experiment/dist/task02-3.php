<!-- task02-3.php -->

<!DOCTYPE html>

<?php
session_start();
?>


<html>

<head>
  <meta charset="UTF-8" />
  <title>タスク説明ページ（3/4）</title>
  <link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>

<div style="width: 50%; float: left; ">
  <h2>タスク説明ページ（3/4）</h2>
  <h2>練習問題</h2>
  <div style="background-color: #caf8eeff; border-radius: 10px;">
      <div style="color: black; width: 95%; margin-left: 2.5%; padding-bottom: 1.5%; padding-top: 1.5%; font-size: large;">
          <b>タスク</b><br>
          ハイライトされた2つの点は何本の線で繋がっていますか？<br>
          できるだけ早く正確に、最小の数を答えてください
      </div>
  </div>
  <br><br>
  <div style="text-align: center;">
    <button type="button" 
      style="width: 200px; height: 200px; background-color: white; color: black; font-size: 64px; border-radius: 10px;" 
      onclick="showModal('正解は3です');">2</button>
    <button type="button" 
      style="width: 200px; height: 200px; background-color: white; color: black; font-size: 64px; margin-left: 15%; border-radius: 10px;" 
      onclick="showModal('正解です。次のページへ進んでください');">3</button>
  </div>
  <br>
  <b>
    ※上のボタンをクリックすると答えが表示されます。<br>
</div>

<!-- モーダル -->
<div id="answerModal" style="
  display:none;
  position:fixed;
  top:0; left:0;
  width:100%; height:100%;
  background:rgba(0,0,0,0.3);
  z-index: 10000;
">
  <div style="
    background:white;
    width:300px;
    margin:200px auto;
    padding:20px;
    font-size:24px;
    text-align:center;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.3);
  ">
    <span id="modalMessage"></span>
    <br><br>
    <button onclick="closeModal()" 
      style="padding: 8px 20px; font-size:20px; border-radius:8px; background:#4CAF50; color:white;">
      OK
    </button>
  </div>
</div>

<!-- 練習問題用のデータと描画 -->
  <canvas id="canvas" width="700" height="700"></canvas>
    <script>
        const canvas = document.getElementById("canvas");
        const ctx = canvas.getContext("2d");

        const edgePoints = [
            { x: 168.323, y:  52.567 },
            { x: 548.686, y: 521.324 },
            { x: 243.938, y: 351.811 },
            { x: 227.109, y:  30.000 },
            { x: 322.253, y: 104.978 },
            { x: 444.802, y: 481.072 },
            { x: 413.980, y: 436.889 },
            { x: 145.188, y: 460.896 },
            { x: 455.243, y: 122.388 },
            { x: 387.786, y: 258.982 },
            { x: 282.319, y: 471.674 },
            { x: 281.459, y: 396.416 },
            { x: 340.516, y: 372.827 },
            { x: 162.278, y: 389.382 },
            { x: 194.781, y: 226.429 },
            { x: 337.263, y: 214.855 },
            { x: 361.523, y: 416.206 },
            { x: 250.159, y: 144.106 },
            { x: 298.868, y: 265.112 },
            { x: 131.550, y: 244.459 },
            { x: 268.240, y: 214.930 },
            { x: 101.582, y: 120.111 },
            { x: 225.274, y: 512.324 },
            { x: 314.819, y: 570.000 },
            { x: 224.080, y: 429.262 },
            { x: 453.142, y: 292.565 },
            { x: 173.574, y: 169.110 },
            { x: 215.841, y: 295.314 },
            { x:  51.314, y: 302.468 },
            { x: 135.445, y: 312.575 }
        ];

        const fixedEdges = [
            [0,19],[9,25],[16,29],[13,19],[2,9],
            [4,17],[2,22],[4,25],[0,3],[21,26],
            [11,14],[4,14],[28,29],[13,22],[9,15],
            [5,11],[19,21],[8,9],[16,24],[10,22],
            [7,18],[1,6],[27,28],[6,23],[18,26],
            [2,20],[14,28],[6,16],[12,25],[11,13],
            [14,19],[13,14],[0,15],[2,14],[3,4],
            [15,17],[9,16],[8,18],[7,24],[15,20],
            [4,8],[4,21],[7,22],[17,26],[23,24],
            [6,15],[10,19],[17,19],[12,24],[3,17],
            [13,16],[9,20],[11,17],[12,22],[12,27],
            [15,25],[20,29],[13,27],[14,15],[12,16],
            [13,29],[2,11],[7,29],[14,27],[12,15],
            [3,26],[3,14],[2,6],[14,29],[14,26],
            [5,10],[4,15],[6,10],[2,24],[11,22],
            [16,25],[2,28],[27,29],[19,29],[15,27],
            [10,12],[5,16],[7,10],[22,23],[1,16],
            [11,23],[9,27],[24,26],[5,25],[21,29]
        ];

        function isIntersect(points, a, b, c, d) {
            if (a === c || a === d || b === c || b === d) return false;
            const p1 = points[a], p2 = points[b];
            const p3 = points[c], p4 = points[d];
            function ccw(x, y, z) {
                return (z.y - x.y) * (y.x - x.x) > (y.y - x.y) * (z.x - x.x);
            }
            return (ccw(p1, p3, p4) !== ccw(p2, p3, p4)) &&
                (ccw(p1, p2, p3) !== ccw(p1, p2, p4));
        }

        function buildMaxFilledGroups(edges, points) {
            const groups = [];
            for (const [a, b] of edges) {
                let added = false;
                for (let gIndex = 0; gIndex < groups.length; gIndex++) {
                    const g = groups[gIndex];
                    const conflict = g.some(([c, d]) => isIntersect(points, a, b, c, d));
                    if (!conflict) {
                        g.push([a, b]);
                        added = true;
                        break;
                    }
                }
                if (!added) {
                    groups.push([[a, b]]);
                }
            }
            for (let loop = 0; loop < groups.length; loop++) {
                for (const [a, b] of edges) {
                    for (let gIndex = 0; gIndex < groups.length; gIndex++) {
                        const g = groups[gIndex];
                        if (g.some(([c, d]) => c === a && d === b)) continue;
                        const conflict = g.some(([c, d]) => isIntersect(points, a, b, c, d));
                        if (!conflict) {
                            g.push([a, b]);
                            break;
                        }
                    }
                }
            }
            groups.sort((g1, g2) => g2.length - g1.length);
            return groups;
        }

        const edgeGroups = buildMaxFilledGroups(fixedEdges, edgePoints);

        let current = 0;
        let next = (current + 1) % edgeGroups.length;
        let alphaCur = 0;
        let alphaNext = 0;
        let isFirst = true;

        const fadeDuration = 5/12;
        let lastTime = performance.now();

        function drawBaseEdges() {
            ctx.lineWidth = 1;
            fixedEdges.forEach(([i, j]) => {
                const p1 = edgePoints[i], p2 = edgePoints[j];
                ctx.strokeStyle = "rgba(0,0,0,0.1)";
                ctx.beginPath();
                ctx.moveTo(p1.x, p1.y);
                ctx.lineTo(p2.x, p2.y);
                ctx.stroke();
            });
        }

        function drawNodes() {
            edgePoints.forEach((pt, idx) => {
                ctx.beginPath();
                ctx.arc(pt.x, pt.y, 6, 0, Math.PI * 2);
                if(idx==6 || idx==26) ctx.fillStyle = "red";
                else ctx.fillStyle = "black";
                ctx.fill();
            });
        }

        function drawGroup(group, alpha) {
            ctx.lineWidth = 1;
            for (const [a, b] of group) {
                const p1 = edgePoints[a], p2 = edgePoints[b];
                ctx.strokeStyle = `rgba(0,0,0,${alpha})`;
                ctx.beginPath();
                ctx.moveTo(p1.x, p1.y);
                ctx.lineTo(p2.x, p2.y);
                ctx.stroke();
            }
        }

        function drawAnimatedEdges(deltaTime) {
            const step = deltaTime / fadeDuration;

            if (isFirst) {
                alphaCur = Math.min(1, alphaCur + step);
                drawGroup(edgeGroups[current], alphaCur);
                if (alphaCur >= 1) {
                    isFirst = false;
                    alphaNext = 0;
                }
            } else {
                alphaCur = Math.max(0, alphaCur - step);
                alphaNext = Math.min(1, alphaNext + step);

                drawGroup(edgeGroups[current], alphaCur);
                drawGroup(edgeGroups[next], alphaNext);

                if (alphaNext >= 1) {
                    current = next;
                    next = (current + 1) % edgeGroups.length;
                    alphaCur = 1;
                    alphaNext = 0;
                }
            }
        }

        function animate(time) {
            const deltaTime = (time - lastTime) / 1000;
            lastTime = time;

            ctx.clearRect(0, 0, canvas.width, canvas.height);
            drawBaseEdges();
            drawAnimatedEdges(deltaTime);
            drawNodes();

            requestAnimationFrame(animate);
        }

        requestAnimationFrame(animate);
        </script>

  <?php
  //echo "(DEBUG) group_id={$_SESSION['group_id']}";
  ?>

  <input type="button" style="width: 200px; height: 50px; background-color: white; color: black; font-size: large; border-radius: 10px;" onclick="location.href='./task02-4.php'" value="次のページへ" />

  </font>
</body>

</html>
