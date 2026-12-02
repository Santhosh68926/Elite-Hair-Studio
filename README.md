# MAC GlamStudio – PHP + SCSS frontend

## Project structure
- `public/index.php` – page markup and PHP arrays for the repeated cards
- `public/assets/css/style.css` – starter CSS used by the page immediately
- `src/scss/style.scss` – editable SCSS source
- `public/assets/images/` – image crops taken from your supplied screenshot
- `public/assets/js/main.js` – mobile navigation toggle

## Run the website
1. Install PHP and Node.js.
2. Open this folder in VS Code.
3. Open a terminal in this folder and run: `npm install -D sass`
4. In terminal 1, run: `npm run sass`
5. In terminal 2, run: `php -S localhost:8000 -t public`
6. Open `http://localhost:8000` in your browser.

Keep the Sass terminal running while editing `src/scss/style.scss`; it updates `public/assets/css/style.css`.

## Image note
Only one screenshot was supplied. The images in `public/assets/images/` are crops from that screenshot, not original high-resolution assets. Some crops include a little of the original card layout. Replacing them with original photos later will improve visual accuracy.
