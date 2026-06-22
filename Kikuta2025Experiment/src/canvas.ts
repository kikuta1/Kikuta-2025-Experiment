// canvas.ts

class Canvas {
    private edgePoints: { x: number; y: number }[] = [];
    private fixedEdges: [number, number][] = [];
    private edgeGroups: [number, number][][] = [];
    private highlightNodes: number[] = [];

    private current = 0;
    private next = 1;
    private alphaCur = 1;
    private alphaNext = 0;
    private isFirst = true;

    private baseEdgeAlpha = 0.2;
    private fadeDuration = 5 / 6;
    private groupMode = "maxfill";

    private animationEnabled = true;
    private animationRunning = false;
    private animationFrameId: number | null = null;

    private ctx: CanvasRenderingContext2D;
    private cvsWidth: number;
    private cvsHeight: number;

    constructor(ctx: CanvasRenderingContext2D, canvasSize: [number, number]) {
        this.ctx = ctx;
        this.cvsWidth = canvasSize[0];
        this.cvsHeight = canvasSize[1];
    }

    /** ハイライトするノードを設定 */
    setHighlightNodes(nodes: number[]) {
        this.highlightNodes = nodes;
    }

    async drawGraph(csvPath: string, pattern: string) {
        if (this.animationRunning && this.animationFrameId !== null) {
            cancelAnimationFrame(this.animationFrameId);
            this.animationRunning = false;
        }

        this.clearCanvas();
        this.applyPattern(pattern);
        await this.loadCSV(csvPath);

        if (this.groupMode !== "none") {
            this.edgeGroups = this.buildGroups(this.groupMode);
            this.startAnimation();
        } else {
            this.drawStaticGraph();
        }
    }

    /** CSV読み込み */
    async loadCSV(csvPath: string) {
        const response = await fetch(csvPath);
        const csvText = await response.text();
        const lines = csvText.trim().split("\n").map(line =>
            line.includes("\t") ? line.split("\t") : line.split(",")
        );

        this.edgePoints = [];
        this.fixedEdges = [];

        const nodeIndexMap: { [key: number]: number } = {};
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
    }

    /** パターン設定 */
    applyPattern(pattern: string) {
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
                this.fadeDuration = 5 / 6;
                break;
            case "c":
                this.groupMode = "maxfill";
                this.baseEdgeAlpha = 0.2;
                this.fadeDuration = 5 / 12;
                break;
            case "d":
                this.groupMode = "maxfill";
                this.baseEdgeAlpha = 0.5;
                this.fadeDuration = 5 / 6;
                break;
            case "e":
                this.groupMode = "maxfill";
                this.baseEdgeAlpha = 0.5;
                this.fadeDuration = 5 / 12;
                break;
            case "f":
                this.groupMode = "incident";
                this.baseEdgeAlpha = 0.2;
                this.fadeDuration = 5 / 6;
                break;
            case "g":
                this.groupMode = "incident";
                this.baseEdgeAlpha = 0.2;
                this.fadeDuration = 5 / 12;
                break;
            case "h":
                this.groupMode = "incident";
                this.baseEdgeAlpha = 0.5;
                this.fadeDuration = 5 / 6;
                break;
            case "i":
                this.groupMode = "incident";
                this.baseEdgeAlpha = 0.5;
                this.fadeDuration = 5 / 12;
                break;
        }
    }

    drawStaticGraph() {
        this.clearCanvas();
        this.drawBaseEdges();
        this.drawNodes();
    }

    /** グループ生成 */
    buildGroups(mode: string) {
        return mode === "incident" ? this.buildIncidentGroups() : this.buildMaxFilledGroups();
    }

    /** Greedy */
    buildMaxFilledGroups(): [number, number][][] {
        const groups: [number, number][][] = [];

        const isIntersect = (
            points: { x: number; y: number }[],
            a: number,
            b: number,
            c: number,
            d: number
        ) => {
            if (a === c || a === d || b === c || b === d) return false;

            const p1 = points[a], p2 = points[b], p3 = points[c], p4 = points[d];

            const ccw = (x: any, y: any, z: any) =>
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

        groups.sort((g1, g2) => g2.length - g1.length);
        return groups;
    }

    /** Egocentric */
    buildIncidentGroups(): [number, number][][] {
        const groups: { [key: number]: [number, number][] } = {};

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

    clearCanvas() {
        this.ctx.setTransform(1, 0, 0, 1, 0, 0);
        this.ctx.clearRect(0, 0, this.cvsWidth, this.cvsHeight);
        this.ctx.fillStyle = "white";
        this.ctx.fillRect(0, 0, this.cvsWidth, this.cvsHeight);
    }
}

(window as any).Canvas = Canvas;