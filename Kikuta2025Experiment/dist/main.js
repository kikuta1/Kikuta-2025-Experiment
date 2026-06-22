// main.ts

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

window.addEventListener("load", () => {
    const app = new App();
    app.init();
}, false);
class App {
    constructor() {
        this.taskId = undefined;
        this.groupId = -1;
        this.tasksetId = -1;
        this.cvsWidth = 700;
        this.cvsHeight = 700;
        this.trialNum = 27;
        this.answerCounter = 0;
        this.fileList = [];
        this.patternList = [];
        this.taskStartList = [];
        this.resTimeList = []; // 回答時刻（UNIX ms）
        this.taskRTList = []; // 反応時間（ms）
        this.resResultList = []; // 回答（2 or 3）
        // ウィンドウサイズ
        this.resWinWList = []; // window.innerWidth
        this.resWinHList = []; // window.innerHeight
        this.cvs = document.getElementById("canvas");
        this.ctx = this.cvs.getContext("2d");
        // Canvas
        this.canvas = new window.Canvas(this.ctx, [this.cvsWidth, this.cvsHeight]);
        const taskIdOp = $("#taskid").attr("value");
        if (taskIdOp == undefined)
            return;
        this.taskId = parseInt(taskIdOp);
        const groupIdOp = $("#group_id").attr("value");
        if (groupIdOp != undefined)
            this.groupId = parseInt(groupIdOp);
        const tasksetIdOp = $("#taskset_id").attr("value");
        if (tasksetIdOp != undefined)
            this.tasksetId = parseInt(tasksetIdOp);
        const trialNumOp = $("#trialnum").attr("value");
        if (trialNumOp != undefined)
            this.trialNum = parseInt(trialNumOp);
        this.nextPageOp = $("#next_page").attr("value");
    }
    init() {
        return __awaiter(this, void 0, void 0, function* () {
            if (this.taskId == undefined) {
                console.error("ERROR: taskId undefined.");
                return;
            }
            this.setupUI(this.taskId);
            yield this.loadLatinTable();
            this.loadAndDrawNextGraph();
        });
    }
    setupUI(taskId) {
        const me = this;
        if (taskId == 2) {
            const button2 = document.getElementById("button_2");
            const button3 = document.getElementById("button_3");
            button2.onclick = () => me.answer(2);
            button3.onclick = () => me.answer(3);
            window.addEventListener("keydown", (e) => {
                const key = e.key;
                if (key === "2")
                    me.answer(2);
                if (key === "3")
                    me.answer(3);
            });
        }
    }
    loadLatinTable() {
        return __awaiter(this, void 0, void 0, function* () {
            const response = yield fetch("./assets/latin.csv");
            const text = yield response.text();
            const lines = text.trim().split("\n").map(l => l.split(","));
            const groupIndex = this.groupId;
            this.patternList = lines[groupIndex - 1];
            this.fileList = [
                "A-rnd.csv", "A-ba.csv", "A-ws.csv",
                "B-rnd.csv", "B-ba.csv", "B-ws.csv",
                "C-rnd.csv", "C-ba.csv", "C-ws.csv",
                "D-rnd.csv", "D-ba.csv", "D-ws.csv",
                "E-rnd.csv", "E-ba.csv", "E-ws.csv",
                "F-rnd.csv", "F-ba.csv", "F-ws.csv",
                "G-rnd.csv", "G-ba.csv", "G-ws.csv",
                "H-rnd.csv", "H-ba.csv", "H-ws.csv",
                "I-rnd.csv", "I-ba.csv", "I-ws.csv",
            ];
        });
    }
    loadAndDrawNextGraph() {
        return __awaiter(this, void 0, void 0, function* () {
            if (this.answerCounter >= this.trialNum) {
                this.writeData();
                return;
            }
            // 問題開始時刻を記録
            const now = Date.now();
            this.taskStartList.push(now);
            const fileName = this.fileList[this.answerCounter];
            const pattern = this.patternList[this.answerCounter % this.patternList.length].trim().toLowerCase();
            const graphPath = "./graph/" + fileName;
            const progressElem = document.getElementById("progress");
            if (progressElem) {
                progressElem.textContent = `${this.answerCounter + 1} / ${this.trialNum}`;
            }
            // node.csv → highlightノード設定
            const highlightNodes = yield this.loadHighlightNodes(fileName);
            this.canvas.setHighlightNodes(highlightNodes);
            // グラフ描画
            this.canvas.drawGraph(graphPath, pattern);
        });
    }
    loadHighlightNodes(fileName) {
        return __awaiter(this, void 0, void 0, function* () {
            try {
                const response = yield fetch("./assets/node.csv");
                if (!response.ok) {
                    console.warn("node.csv not found");
                    return [];
                }
                const text = yield response.text();
                const lines = text.trim().split("\n").map(line => line.split(","));
                for (const row of lines) {
                    if (row[0].trim() === fileName.trim()) {
                        const nodes = row
                            .slice(1)
                            .map(v => parseInt(v.trim()))
                            .filter(n => !isNaN(n));
                        console.log("Highlight for", fileName, ":", nodes);
                        return nodes;
                    }
                }
            }
            catch (err) {
                console.warn("Error loading node.csv:", err);
            }
            return [];
        });
    }
    // アンサー処理
    answer(value) {
        const answerTime = Date.now(); // 解答時刻
        // ウィンドウサイズを記録
        const winW = window.innerWidth;
        const winH = window.innerHeight;
        this.resWinWList.push(winW);
        this.resWinHList.push(winH);
        this.resTimeList.push(answerTime);
        const startTime = this.taskStartList[this.answerCounter]; // 開始時刻
        const rt = answerTime - startTime; // 反応時間（ms）
        this.taskRTList.push(rt);
        this.resResultList.push(value);
        this.answerCounter++;
        const progressElem = document.getElementById("progress");
        if (progressElem) {
            progressElem.textContent =
                `${Math.min(this.answerCounter + 1, this.trialNum)} / ${this.trialNum}`;
        }
        if (this.answerCounter < this.trialNum) {
            this.loadAndDrawNextGraph();
        }
        else {
            this.writeData();
        }
    }
    // 書き込み
    writeData() {
        const me = this;
        $.ajax({
            async: true,
            type: "POST",
            url: "./receive-ans.php",
            data: {
                task_id: [me.taskId],
                task_start: this.taskStartList,
                answer_time: this.resTimeList,
                rt: this.taskRTList,
                res_result: this.resResultList,
                res_win_w: this.resWinWList,
                res_win_h: this.resWinHList,
            },
        })
            .done(function () {
            if (me.nextPageOp != undefined) {
                window.location.href = me.nextPageOp;
            }
            else {
                window.location.href = "./";
            }
        })
            .fail(function (xhr, status, error) {
            console.error("Ajax Error:", status, error);
        });
    }
}
//# sourceMappingURL=main.js.map