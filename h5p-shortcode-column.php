<?php
/*
Plugin Name: H5P Shortcode Column
Plugin URI: https://github.com/YOUR_GITHUB_USERNAME/h5p-shortcode-column
Description: Adds a Shortcode column to the H5P content list page in WordPress admin.
Version: 1.0.0
Author: Hessameddin Ayoubi
Author URI: https://github.com/YOUR_GITHUB_USERNAME
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: h5p-shortcode-column
*/

if (!defined('ABSPATH')) {
    exit;
}

add_action('admin_footer', function () {
    if (!isset($_GET['page']) || $_GET['page'] !== 'h5p') {
        return;
    }
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        setTimeout(function () {
            var table = document.querySelector('table');
            if (!table) return;

            var rows = table.querySelectorAll('tr');

            rows.forEach(function (row, rowIndex) {
                var cells = row.querySelectorAll('th, td');
                if (cells.length < 6) return;

                // Header row
                if (rowIndex === 0 || row.querySelector('th')) {
                    var hasShortcodeHeader = false;

                    cells.forEach(function (cell) {
                        if ((cell.innerText || '').trim().toLowerCase() === 'shortcode') {
                            hasShortcodeHeader = true;
                        }
                    });

                    if (!hasShortcodeHeader) {
                        var shortcodeHeader = document.createElement(cells[0].tagName.toLowerCase());
                        shortcodeHeader.textContent = 'Shortcode';

                        // Insert after ID column (originally 6th column, index 5)
                        if (cells[5]) {
                            cells[5].parentNode.insertBefore(shortcodeHeader, cells[5].nextSibling);
                        }
                    }
                    return;
                }

                // Avoid adding twice
                var hasShortcodeCell = false;
                cells.forEach(function (cell) {
                    if (cell.classList && cell.classList.contains('h5p-shortcode-col')) {
                        hasShortcodeCell = true;
                    }
                });
                if (hasShortcodeCell) return;

                // Original ID column is 6th column
                var idText = (cells[5].innerText || '').trim();
                if (!/^\d+$/.test(idText)) return;

                var shortcodeCell = document.createElement('td');
                shortcodeCell.className = 'h5p-shortcode-col';

                var input = document.createElement('input');
                input.type = 'text';
                input.readOnly = true;
                input.value = '[h5p id="' + idText + '"]';
                input.style.width = '160px';
                input.style.fontFamily = 'monospace';
                input.addEventListener('click', function () {
                    this.select();
                });

                shortcodeCell.appendChild(input);

                // Insert after ID column
                cells[5].parentNode.insertBefore(shortcodeCell, cells[5].nextSibling);
            });
        }, 1500);
    });
    </script>
    <?php
});
