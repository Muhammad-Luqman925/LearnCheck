<?php
if (class_exists('ZipArchive')) {
    echo "✅ ZipArchive aktif!";
} else {
    echo "❌ ZipArchive tidak ditemukan.";
}
