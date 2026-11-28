(function () {
  var box = document.querySelector('[data-qr]');
  if (box && typeof qrcode !== 'undefined') {
    var qr = qrcode(0, 'M');           // ukuran otomatis, koreksi galat M
    qr.addData(box.getAttribute('data-qr'));
    qr.make();
    box.innerHTML = qr.createSvgTag({ scalable: true, cellSize: 4, margin: 16, alt: 'QR lacak kiriman' });
  }
  var btn = document.querySelector('[data-print]');
  if (btn) btn.addEventListener('click', function () { window.print(); });
})();
