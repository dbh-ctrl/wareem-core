/* Jeux WAREEM, version minimale : JavaScript natif, sans dépendance. */
(function () {
	'use strict';

	function initQuiz(root) {
		var questions = Array.prototype.slice.call(root.querySelectorAll('.wareem-game__question'));
		var result = root.querySelector('.wareem-game__result');
		var next = root.querySelector('.wareem-game__next');
		var current = 0;
		var score = 0;

		function show(index) {
			questions.forEach(function (q, i) { q.hidden = i !== index; });
			next.hidden = true;
			result.hidden = true;
		}

		function finish() {
			questions.forEach(function (q) { q.hidden = true; });
			result.hidden = false;
			result.textContent = 'Vous avez obtenu ' + score + ' sur ' + questions.length + '. Bravo, vous avez participé.';
			next.hidden = true;
		}

		questions.forEach(function (q) {
			var answer = parseInt(q.getAttribute('data-answer'), 10);
			q.querySelectorAll('.wareem-game__choice').forEach(function (btn) {
				btn.addEventListener('click', function () {
					if (parseInt(btn.getAttribute('data-choice'), 10) === answer) {
						score++;
						btn.classList.add('is-correct');
					} else {
						btn.classList.add('is-wrong');
					}
					q.querySelectorAll('.wareem-game__choice').forEach(function (b) { b.disabled = true; });
					next.hidden = false;
				});
			});
		});

		next.addEventListener('click', function () {
			current++;
			if (current < questions.length) {
				show(current);
			} else {
				finish();
			}
		});

		if (questions.length) {
			show(0);
		}
	}

	function initWheel(root) {
		var wheel = root.querySelector('.wareem-game__wheel');
		var spin = root.querySelector('.wareem-game__spin');
		var result = root.querySelector('.wareem-game__result');
		var segments = wheel.getAttribute('data-segments').split('|');
		var angle = 0;

		spin.addEventListener('click', function () {
			var index = Math.floor(Math.random() * segments.length);
			var slice = 360 / segments.length;
			// Le repère est en haut ; la roue tourne dans le sens horaire.
			var target = (360 - (index * slice + slice / 2)) % 360;
			var base = Math.floor(angle / 360) * 360;
			angle = base + 360 * 3 + target;
			wheel.style.transform = 'rotate(' + angle + 'deg)';
			spin.disabled = true;
			setTimeout(function () {
				result.hidden = false;
				result.textContent = 'Résultat : ' + segments[index] + '. Merci d\'avoir participé.';
				spin.disabled = false;
			}, 3200);
		});
	}

	function initScratch(root) {
		var canvas = root.querySelector('.wareem-game__canvas');
		var ctx = canvas.getContext('2d');
		var reveal = root.querySelector('.wareem-game__reveal');
		var moves = 0;
		var done = false;

		function paintCover() {
			var grad = ctx.createLinearGradient(0, 0, canvas.width, canvas.height);
			grad.addColorStop(0, '#c2bed8');
			grad.addColorStop(1, '#f2af26');
			ctx.globalCompositeOperation = 'source-over';
			ctx.fillStyle = grad;
			ctx.fillRect(0, 0, canvas.width, canvas.height);
		}

		function scratchAt(x, y) {
			ctx.globalCompositeOperation = 'destination-out';
			ctx.beginPath();
			ctx.arc(x, y, 18, 0, Math.PI * 2);
			ctx.fill();
		}

		function positionOf(e) {
			var rect = canvas.getBoundingClientRect();
			var point = e.touches ? e.touches[0] : e;
			return {
				x: (point.clientX - rect.left) * (canvas.width / rect.width),
				y: (point.clientY - rect.top) * (canvas.height / rect.height)
			};
		}

		function revealedRatio() {
			var data = ctx.getImageData(0, 0, canvas.width, canvas.height).data;
			var cleared = 0;
			for (var i = 3; i < data.length; i += 4 * 8) {
				if (data[i] === 0) { cleared++; }
			}
			return cleared / (data.length / (4 * 8));
		}

		var drawing = false;
		function start(e) { drawing = true; e.preventDefault(); move(e); }
		function stop() { drawing = false; }
		function move(e) {
			if (!drawing || done) { return; }
			var p = positionOf(e);
			scratchAt(p.x, p.y);
			moves++;
			if (moves % 15 === 0 && revealedRatio() > 0.5) {
				done = true;
				canvas.style.transition = 'opacity .4s';
				canvas.style.opacity = '0';
				reveal.classList.add('is-visible');
			}
		}

		paintCover();
		canvas.addEventListener('mousedown', start);
		canvas.addEventListener('mousemove', move);
		canvas.addEventListener('mouseup', stop);
		canvas.addEventListener('mouseleave', stop);
		canvas.addEventListener('touchstart', start, { passive: false });
		canvas.addEventListener('touchmove', move, { passive: false });
		canvas.addEventListener('touchend', stop);
	}

	document.addEventListener('DOMContentLoaded', function () {
		document.querySelectorAll('[data-wareem-game]').forEach(function (root) {
			var type = root.getAttribute('data-wareem-game');
			if (type === 'quiz') { initQuiz(root); }
			if (type === 'wheel') { initWheel(root); }
			if (type === 'scratch') { initScratch(root); }
		});
	});
})();
