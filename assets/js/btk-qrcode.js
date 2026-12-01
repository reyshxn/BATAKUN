/**
 * BATAKUN Local QR Code SVG Generator (100% offline, zero external CDN)
 * Supports Byte mode (UTF-8) with Error Correction Level M (Version 1-10).
 */
(function (root) {
  'use strict';

  var GF_EXP = new Array(512);
  var GF_LOG = new Array(256);
  (function () {
    var x = 1;
    for (var i = 0; i < 255; i++) {
      GF_EXP[i] = x;
      GF_LOG[x] = i;
      x <<= 1;
      if (x & 0x100) x ^= 0x11d;
    }
    for (var j = 255; j < 512; j++) GF_EXP[j] = GF_EXP[j - 255];
  })();

  function gfMul(a, b) {
    return (a === 0 || b === 0) ? 0 : GF_EXP[GF_LOG[a] + GF_LOG[b]];
  }

  function rsGenPoly(deg) {
    var poly = [1];
    for (var i = 0; i < deg; i++) {
      var next = new Array(poly.length + 1).fill(0);
      var factor = GF_EXP[i];
      for (var j = 0; j < poly.length; j++) {
        next[j] ^= poly[j];
        next[j + 1] ^= gfMul(poly[j], factor);
      }
      poly = next;
    }
    return poly;
  }

  function rsEncode(data, ecLen) {
    var gen = rsGenPoly(ecLen);
    var res = data.slice();
    for (var i = 0; i < ecLen; i++) res.push(0);
    for (var j = 0; j < data.length; j++) {
      var coef = res[j];
      if (coef !== 0) {
        for (var k = 0; k < gen.length; k++) {
          res[j + k] ^= gfMul(gen[k], coef);
        }
      }
    }
    return res.slice(data.length);
  }

  // Version 1..10 Level M capacities (total data codewords, ec codewords per block, num blocks)
  var VER_M = [
    null,
    [16, 10, 1], [28, 16, 1], [44, 26, 1], [64, 18, 2], [86, 24, 2],
    [108, 16, 4], [124, 18, 4], [154, 22, 4], [182, 22, 5], [216, 26, 5]
  ];
  var ALIGN = [
    null, [], [6, 18], [6, 22], [6, 26], [6, 30], [6, 34],
    [6, 22, 38], [6, 24, 42], [6, 26, 46], [6, 28, 50]
  ];

  function toUtf8Bytes(str) {
    var bytes = [];
    for (var i = 0; i < str.length; i++) {
      var c = str.charCodeAt(i);
      if (c < 0x80) bytes.push(c);
      else if (c < 0x800) bytes.push(0xc0 | (c >> 6), 0x80 | (c & 0x3f));
      else bytes.push(0xe0 | (c >> 12), 0x80 | ((c >> 6) & 0x3f), 0x80 | (c & 0x3f));
    }
    return bytes;
  }

  function buildQrMatrix(text) {
    var bytes = toUtf8Bytes(String(text || ''));
    var ver = 1;
    while (ver <= 10) {
      var cap = VER_M[ver][0];
      var hdrBytes = ver >= 10 ? 3 : 2;
      if (bytes.length + hdrBytes <= cap) break;
      ver++;
    }
    if (ver > 10) {
      bytes = bytes.slice(0, 210);
      ver = 10;
    }

    var spec = VER_M[ver];
    var totalData = spec[0], ecPerBlock = spec[1], numBlocks = spec[2];
    var bits = [];
    function pushBits(val, len) {
      for (var i = len - 1; i >= 0; i--) bits.push((val >> i) & 1);
    }

    pushBits(4, 4); // Byte mode
    pushBits(bytes.length, ver >= 10 ? 16 : 8);
    for (var i = 0; i < bytes.length; i++) pushBits(bytes[i], 8);
    var maxBits = totalData * 8;
    for (var t = 0; t < 4 && bits.length < maxBits; t++) bits.push(0);
    while (bits.length % 8 !== 0) bits.push(0);
    var pad = [0xec, 0x11], pi = 0;
    while (bits.length < maxBits) {
      pushBits(pad[pi++ % 2], 8);
    }

    var codewords = [];
    for (var b = 0; b < bits.length; b += 8) {
      var v = 0;
      for (var k = 0; k < 8; k++) v = (v << 1) | bits[b + k];
      codewords.push(v);
    }

    // Split into blocks & interleave
    var baseLen = Math.floor(totalData / numBlocks);
    var extra = totalData % numBlocks;
    var dataBlocks = [], ecBlocks = [], pos = 0;
    for (var bl = 0; bl < numBlocks; bl++) {
      var len = baseLen + (bl >= numBlocks - extra ? 1 : 0);
      var blk = codewords.slice(pos, pos + len);
      pos += len;
      dataBlocks.push(blk);
      ecBlocks.push(rsEncode(blk, ecPerBlock));
    }

    var finalBytes = [];
    var maxLen = baseLen + (extra > 0 ? 1 : 0);
    for (var c = 0; c < maxLen; c++) {
      for (var bl2 = 0; bl2 < numBlocks; bl2++) {
        if (c < dataBlocks[bl2].length) finalBytes.push(dataBlocks[bl2][c]);
      }
    }
    for (var e = 0; e < ecPerBlock; e++) {
      for (var bl3 = 0; bl3 < numBlocks; bl3++) {
        finalBytes.push(ecBlocks[bl3][e]);
      }
    }

    var size = ver * 4 + 17;
    var mat = [];
    var fixed = [];
    for (var r = 0; r < size; r++) {
      mat.push(new Array(size).fill(0));
      fixed.push(new Array(size).fill(false));
    }

    function setMod(r, c, val) {
      if (r < 0 || c < 0 || r >= size || c >= size) return;
      mat[r][c] = val ? 1 : 0;
      fixed[r][c] = true;
    }

    function drawFinder(top, left) {
      for (var r = -1; r <= 7; r++) {
        for (var c = -1; c <= 7; c++) {
          var isSep = r === -1 || r === 7 || c === -1 || c === 7;
          var on = !isSep && (r === 0 || r === 6 || c === 0 || c === 6 || (r >= 2 && r <= 4 && c >= 2 && c <= 4));
          setMod(top + r, left + c, on);
        }
      }
    }

    drawFinder(0, 0);
    drawFinder(0, size - 7);
    drawFinder(size - 7, 0);

    for (var idx = 8; idx < size - 8; idx++) {
      setMod(6, idx, idx % 2 === 0);
      setMod(idx, 6, idx % 2 === 0);
    }
    setMod(size - 8, 8, 1);

    var ap = ALIGN[ver];
    for (var ai = 0; ai < ap.length; ai++) {
      for (var aj = 0; aj < ap.length; aj++) {
        var ar = ap[ai], ac = ap[aj];
        if (fixed[ar][ac]) continue;
        for (var dr = -2; dr <= 2; dr++) {
          for (var dc = -2; dc <= 2; dc++) {
            setMod(ar + dr, ac + dc, Math.max(Math.abs(dr), Math.abs(dc)) !== 1);
          }
        }
      }
    }

    // Reserve format info
    for (var f = 0; f < 9; f++) {
      if (f !== 6) { fixed[8][f] = true; fixed[f][8] = true; }
    }
    for (var f2 = 0; f2 < 8; f2++) {
      fixed[8][size - 1 - f2] = true;
      fixed[size - 1 - f2][8] = true;
    }

    // Place data bits with mask 0 ((r + c) % 2 === 0)
    var bitIdx = 0;
    var totalBits = finalBytes.length * 8;
    var dir = -1;
    for (var col = size - 1; col > 0; col -= 2) {
      if (col === 6) col--;
      for (var row = (dir === -1 ? size - 1 : 0); row >= 0 && row < size; row += dir) {
        for (var dx = 0; dx < 2; dx++) {
          var cc = col - dx;
          if (fixed[row][cc]) continue;
          var bit = 0;
          if (bitIdx < totalBits) {
            bit = (finalBytes[bitIdx >> 3] >> (7 - (bitIdx & 7))) & 1;
            bitIdx++;
          }
          if ((row + cc) % 2 === 0) bit ^= 1;
          mat[row][cc] = bit;
        }
      }
      dir = -dir;
    }

    // Format info for Level M (00), Mask 0 (000) -> 15-bit BCH + mask 101010000010010 = 0x5412 -> Level M Mask 0 = 0x5412 ^ 0x0000 = 0x5412?
    // Precomputed Level M (00) Mask 0 format bits: 101010000010010 (MSB first)
    var fmt = 0x5412;
    for (var fi = 0; fi < 15; fi++) {
      var bval = (fmt >> (14 - fi)) & 1;
      if (fi < 6) mat[8][fi] = bval;
      else if (fi < 8) mat[8][fi + 1] = bval;
      else mat[8][size - 15 + fi] = bval;

      if (fi < 8) mat[size - 1 - fi][8] = bval;
      else if (fi < 9) mat[15 - fi][8] = bval;
      else mat[14 - fi][8] = bval;
    }

    return mat;
  }

  function toSvg(text, px) {
    var mat = buildQrMatrix(text);
    var n = mat.length;
    var quiet = 2;
    var total = n + quiet * 2;
    var size = px || 160;
    var paths = [];
    for (var r = 0; r < n; r++) {
      for (var c = 0; c < n; c++) {
        if (mat[r][c]) {
          paths.push('M' + (c + quiet) + ',' + (r + quiet) + 'h1v1h-1z');
        }
      }
    }
    return '<svg xmlns="http://www.w3.org/2000/svg" width="' + size + '" height="' + size + '" viewBox="0 0 ' + total + ' ' + total + '" shape-rendering="crispEdges">'
      + '<rect width="' + total + '" height="' + total + '" fill="#ffffff"/>'
      + '<path d="' + paths.join('') + '" fill="#111827"/>'
      + '</svg>';
  }

  function renderAll() {
    var els = document.querySelectorAll('[data-btk-qr]');
    for (var i = 0; i < els.length; i++) {
      var val = els[i].getAttribute('data-btk-qr');
      var sz = parseInt(els[i].getAttribute('data-btk-qr-size') || '160', 10);
      if (val) els[i].innerHTML = toSvg(val, sz);
    }
  }

  document.addEventListener('DOMContentLoaded', renderAll);

  root.BtkQR = {
    toSvg: toSvg,
    render: function (el, text, size) {
      if (el) el.innerHTML = toSvg(text, size || 160);
    },
    renderAll: renderAll
  };
})(window);
