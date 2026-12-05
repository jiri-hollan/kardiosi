/*****************************narediPdfFunction*********************************************/
// Iz predogleda (div #tretja) naredi PDF A4 in ga shrani.
// Chrome/Edge: odpre okno "Shrani kot" (zapomni si zadnjo mapo).
// Drugi brskalniki: PDF se prenese v mapo za prenose.
// Po uspešnem shranjevanju vpraša za shranjevanje v bazo (kot pri "natisni").

function imePdfFunction() {
  let d = new Date();
  let datum = d.getFullYear() + "-" + String(d.getMonth() + 1).padStart(2, "0") + "-" + String(d.getDate()).padStart(2, "0");
  let ime = (document.title || "bolnik").trim();
  // odstrani znake, ki niso dovoljeni v imenu datoteke
  ime = ime.replace(/[\\\/:*?"<>|]/g, "").replace(/\s+/g, " ");
  return ime + " " + datum + ".pdf";
}

function slikeNalozeneFunction(el) {
  let slike = Array.from(el.getElementsByTagName("img"));
  return Promise.all(slike.map(function (img) {
    if (img.complete) return Promise.resolve();
    return new Promise(function (res) { img.onload = res; img.onerror = res; });
  }));
}

async function narediPdfFunction() {
  if (typeof html2canvas === "undefined" || typeof window.jspdf === "undefined") {
    alert("Knjižnici za PDF se nista naložili (ni internetne povezave?).\nUporabi 'natisni'.");
    return;
  }

  ogledFunction(); // poskrbi, da je predogled (#tretja) prikazan
  let imeDatoteke = imePdfFunction();

  // 1. Najprej izberi mesto shranjevanja (mora biti takoj po kliku)
  let rocaj = null;
  if (window.showSaveFilePicker) {
    try {
      rocaj = await window.showSaveFilePicker({
        id: "anestizPdf",
        suggestedName: imeDatoteke,
        types: [{ description: "PDF dokument", accept: { "application/pdf": [".pdf"] } }]
      });
    } catch (e) {
      if (e.name === "AbortError") { // uporabnik je preklical
        ogledFunction();
        return;
      }
      rocaj = null; // drug problem -> navaden prenos
    }
  }

  // 2. Naredi PDF iz predogleda
  let el = document.getElementById("tretja");
  let navbar = document.getElementById("navbar");
  let stanje = document.getElementById("stanje");
  navbar.style.display = "none";
  if (stanje) stanje.style.display = "none";
  document.body.style.cursor = "wait";
  let pdfBlob;
  try {
    await slikeNalozeneFunction(el);
    let scrollY = window.scrollY;
    window.scrollTo(0, 0);
    let canvas = await html2canvas(el, { scale: 2, useCORS: true, backgroundColor: "#ffffff" });
    window.scrollTo(0, scrollY);

    let pdf = new window.jspdf.jsPDF({ orientation: "portrait", unit: "mm", format: "a4" });
    let sirina = 210, visina = 297;
    // ohrani razmerje, vse na eno stran A4
    let razmerje = Math.min(sirina / canvas.width, visina / canvas.height);
    let w = canvas.width * razmerje, h = canvas.height * razmerje;
    pdf.addImage(canvas.toDataURL("image/jpeg", 0.95), "JPEG", (sirina - w) / 2, 0, w, h);
    pdf.setProperties({ title: document.title, creator: "anestiz" });
    pdfBlob = pdf.output("blob");
  } catch (e) {
    alert("Napaka pri izdelavi PDF: " + e.message);
    pdfBlob = null;
  } finally {
    document.body.style.cursor = "";
    if (stanje) stanje.style.display = "";
    ogledFunction();
  }
  if (!pdfBlob) return;

  // 3. Shrani
  try {
    if (rocaj) {
      let pisalo = await rocaj.createWritable();
      await pisalo.write(pdfBlob);
      await pisalo.close();
    } else {
      let a = document.createElement("a");
      a.href = URL.createObjectURL(pdfBlob);
      a.download = imeDatoteke;
      document.body.appendChild(a);
      a.click();
      a.remove();
      setTimeout(function () { URL.revokeObjectURL(a.href); }, 10000);
    }
  } catch (e) {
    alert("PDF ni bil shranjen: " + e.message);
    return;
  }

  // 4. Kot pri "natisni": vprašaj za shranjevanje v bazo
  novBolnikFunction(0);
}
