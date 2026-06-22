// canvas.js
"use strict";

var __awaiter = (this && this.__awaiter) || function (thisArg, _arguments, P, generator) {
    function adopt(value) { return value instanceof P ? value : new P(function (resolve) { resolve(value); }); }
    return new (P || (P = Promise))(function (resolve, reject) {
        function fulfilled(value) { try { step(generator.next(value)); } catch (e) { reject(e); } }
        function rejected(value) { try { step(generator["throw"](value)); } catch (e) { reject(e); } }
        function step(result) { result.done ? resolve(result.value) : adopt(result.value).then(fulfilled, rejected); }
        step((generator = generator.apply(thisArg, _arguments || [])).next());
    });
};

class Canvas {
    constructor(ctx, canvasSize) {
        this.edgePoints = [];
        this.fixedEdges = [];
        this.edgeGroups = [];
        this.highlightNodes = [];

        this.current = 0;
        this.next = 1;
        this.alphaCur = 1;
        this.alphaNext = 0;
        this.isFirst = true;

        this.baseEdgeAlpha = 0.2;
        this.fadeDuration = 5/6;
        this.groupMode = "maxfill";

        this.animationEnabled = true;
        this.animationRunning = false;
        this.animationFrameId = null;

        this.ctx = ctx;
        this.cvsWidth = canvasSize[0];
        this.cvsHeight = canvasSize[1];
    }

    /** ハイライトするノードを設定 */
    setHighlightNodes(nodes) {
        this.highlightNodes = nodes;
    }

    drawGraph(csvPath, pattern) {
        return __awaiter(this, void 0, void 0, function* () {
            if (this.animationRunning && this.animationFrameId !== null) {
                cancelAnimationFrame(this.animationFrameId);
                this.animationRunning = false;
            }

            this.clearCanvas();
            this.applyPattern(pattern);
            yield this.loadCSV(csvPath);

            if (this.groupMode !== "none") {
                this.edgeGroups = this.buildGroups(this.groupMode);
                this.startAnimation();
            } else {
                this.drawStaticGraph();
            }
        });
    }

    /** CSV読み込み */
    loadCSV(csvPath) {
        return __awaiter(this, void 0, void 0, function* () {
            const response = yield fetch(csvPath);
            const csvText = yield response.text();
            const lines = csvText.trim().split("\n").map(line =>
                line.includes("\t") ? line.split("\t") : line.split(",")
            );

            this.edgePoints = [];
            this.fixedEdges = [];

            const nodeIndexMap = {};
            let nodeCounter = 0;

            for (const row of lines) {
                if (row[0] === "N") {
                    const num = parseInt(row[1]);
                    const x = parseFloat(row[2]) * this.cvsWidth;
                    const y = parseFloat(row[3]) * this.cvsHeight;
                    this.edgePoints.push({ x, y });
                    nodeIndexMap[num] = nodeCounter++;
                } else if (row[0] === "E") {
                    const a = nodeIndexMap[parseInt(row[1])];
                    const b = nodeIndexMap[parseInt(row[2])];
                    if (a !== undefined && b !== undefined)
                        this.fixedEdges.push([a, b]);
                }
            }

            console.log("Loaded", csvPath, "nodes:", this.edgePoints.length, "edges:", this.fixedEdges.length);
        });
    }

    /** パターン設定 */
    applyPattern(pattern) {
        this.groupMode = "maxfill";
        this.baseEdgeAlpha = 0.2;
        this.fadeDuration = 0.8;
        this.animationEnabled = true;

        switch (pattern) {
            case "a":
                this.groupMode = "none";
                this.baseEdgeAlpha = 1.0;
                this.animationEnabled = false;
                break;
            case "b":
                this.groupMode = "maxfill";
                this.baseEdgeAlpha = 0.2;
                this.fadeDuration = 5/6;
                break;
            case "c":
                this.groupMode = "maxfill";
                this.baseEdgeAlpha = 0.2;
                this.fadeDuration = 5/12;
                break;
            case "d":
                this.groupMode = "maxfill";
                this.baseEdgeAlpha = 0.5;
                this.fadeDuration = 5/6;
                break;
            case "e":
                this.groupMode = "maxfill";
                this.baseEdgeAlpha = 0.5;
                this.fadeDuration = 5/12;
                break;
            case "f":
                this.groupMode = "incident";
                this.baseEdgeAlpha = 0.2;
                this.fadeDuration = 5/6;
                break;
            case "g":
                this.groupMode = "incident";
                this.baseEdgeAlpha = 0.2;
                this.fadeDuration = 5/12;
                break;
            case "h":
                this.groupMode = "incident";
                this.baseEdgeAlpha = 0.5;
                this.fadeDuration = 5/6;
                break;
            case "i":
                this.groupMode = "incident";
                this.baseEdgeAlpha = 0.5;
                this.fadeDuration = 5/12;
                break;
        }
    }

    drawStaticGraph() {
        this.clearCanvas();
        this.drawBaseEdges();
        this.drawNodes();
    }

    /** グループ生成 */
    buildGroups(mode) {
        return mode === "incident" ? this.buildIncidentGroups() : this.buildMaxFilledGroups();
    }

    /** Greedy */
    buildMaxFilledGroups() {
        const groups = [];

        const isIntersect = (points, a, b, c, d) => {
            if (a === c || a === d || b === c || b === d) return false;

            const p1 = points[a], p2 = points[b], p3 = points[c], p4 = points[d];

            const ccw = (x, y, z) =>
                (z.y - x.y) * (y.x - x.x) > (y.y - x.y) * (z.x - x.x);

            return (ccw(p1, p3, p4) !== ccw(p2, p3, p4)) &&
                   (ccw(p1, p2, p3) !== ccw(p1, p2, p4));
        };

        for (const [a, b] of this.fixedEdges) {
            let added = false;

            for (const g of groups) {
                const conflict = g.some(([c, d]) =>
                    isIntersect(this.edgePoints, a, b, c, d)
                );

                if (!conflict) {
                    g.push([a, b]);
                    added = true;
                    break;
                }
            }

            if (!added) groups.push([[a, b]]);
        }

        for (let loop = 0; loop < groups.length; loop++) {
            for (const [a, b] of this.fixedEdges) {
                for (const g of groups) {
                    if (g.some(([c, d]) => c === a && d === b)) continue;

                    const conflict = g.some(([c, d]) =>
                        isIntersect(this.edgePoints, a, b, c, d)
                    );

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

    /** Egocentric */
    buildIncidentGroups() {
        const groups = {};

        for (const [a, b] of this.fixedEdges) {
            if (!groups[a]) groups[a] = [];
            if (!groups[b]) groups[b] = [];

            groups[a].push([a, b]);
            groups[b].push([a, b]);
        }

        return Object.values(groups);
    }

    /** 描画 */
    drawBaseEdges() {
        this.ctx.lineWidth = 2;

        for (const [i, j] of this.fixedEdges) {
            const p1 = this.edgePoints[i];
            const p2 = this.edgePoints[j];

            this.ctx.strokeStyle = `rgba(0,0,0,${this.baseEdgeAlpha})`;
            this.ctx.beginPath();
            this.ctx.moveTo(p1.x, p1.y);
            this.ctx.lineTo(p2.x, p2.y);
            this.ctx.stroke();
        }
    }

    /** ノード描画 */
    drawNodes() {
        this.edgePoints.forEach((pt, i) => {
            this.ctx.beginPath();
            this.ctx.arc(pt.x, pt.y, 6, 0, Math.PI * 2);

            if (this.highlightNodes.includes(i)) {
                this.ctx.fillStyle = "red";
            } else {
                this.ctx.fillStyle = "black";
            }

            this.ctx.fill();
        });
    }

    drawGroup(group, alpha) {
        this.ctx.lineWidth = 2;

        for (const [a, b] of group) {
            const p1 = this.edgePoints[a];
            const p2 = this.edgePoints[b];

            this.ctx.strokeStyle = `rgba(0,0,0,${alpha})`;
            this.ctx.beginPath();
            this.ctx.moveTo(p1.x, p1.y);
            this.ctx.lineTo(p2.x, p2.y);
            this.ctx.stroke();
        }
    }

    /** アニメーション開始 */
    startAnimation() {
        if (this.animationRunning) return;

        this.animationRunning = true;
        this.current = 0;
        this.next = 1 % this.edgeGroups.length;
        this.alphaCur = 1;
        this.alphaNext = 0;
        this.isFirst = true;

        let lastTime = performance.now();

        const animate = (time) => {
            const deltaTime = (time - lastTime) / 1000; // 秒
            lastTime = time;

            this.clearCanvas();
            this.drawBaseEdges();

            if (this.edgeGroups.length > 0 && this.animationEnabled)
                this.animateEdges(deltaTime);

            this.drawNodes();

            this.animationFrameId = requestAnimationFrame(animate);
        };

        requestAnimationFrame(animate);
    }

    animateEdges(deltaTime) {
        const step = deltaTime / this.fadeDuration;

        if (this.isFirst) {
            this.alphaCur = Math.min(1, this.alphaCur + step);
            this.drawGroup(this.edgeGroups[this.current], this.alphaCur);

            if (this.alphaCur >= 1)
                this.isFirst = false;
        } else {
            this.alphaCur = Math.max(0, this.alphaCur - step);
            this.alphaNext = Math.min(1, this.alphaNext + step);

            this.drawGroup(this.edgeGroups[this.current], this.alphaCur);
            this.drawGroup(this.edgeGroups[this.next], this.alphaNext);

            if (this.alphaNext >= 1) {
                this.current = this.next;
                this.next = (this.current + 1) % this.edgeGroups.length;
                this.alphaCur = 1;
                this.alphaNext = 0;
            }
        }
    }

    clearCanvas() {
        this.ctx.setTransform(1, 0, 0, 1, 0, 0);
        this.ctx.clearRect(0, 0, this.cvsWidth, this.cvsHeight);
        this.ctx.fillStyle = "white";
        this.ctx.fillRect(0, 0, this.cvsWidth, this.cvsHeight);
    }
}

window.Canvas = Canvas;