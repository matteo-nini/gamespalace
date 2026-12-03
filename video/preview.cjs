// anteprima: node preview.cjs <scena?params> <secondi> <out.png>
const { chromium } = require("/opt/node-tools/node_modules/playwright");
const { pathToFileURL } = require("url");
(async () => {
  const [sc, t, out] = process.argv.slice(2);
  const b = await chromium.launch(); const p = await b.newPage({ viewport: { width: 1920, height: 1080 } });
  const [f, q] = sc.split("?");
  await p.goto(pathToFileURL(__dirname + "/scenes/" + f).href + (q ? "?" + q : ""));
  await p.waitForSelector("body[data-ready]", { state: "attached" });
  await p.evaluate((ms) => document.getAnimations().forEach((a) => { a.pause(); a.currentTime = ms; }), t * 1000);
  console.log(await p.evaluate(() => checkText()));
  await p.screenshot({ path: out }); await b.close();
})();
