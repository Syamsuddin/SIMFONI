#!/bin/bash

# SIMFONI Manual Book PDF Generator
# Script untuk mengkonversi manual book dari Markdown ke PDF

echo "🚀 SIMFONI Manual Book PDF Generator"
echo "=================================="

# Check if pandoc is installed
if command -v pandoc &> /dev/null; then
    echo "✅ Pandoc ditemukan, mencoba berbagai PDF engine..."
    
    # First, always create HTML version
    echo "📄 Membuat HTML terlebih dahulu..."
    pandoc docs/MANUAL_BOOK_SIMFONI.md \
        -o docs/MANUAL_BOOK_SIMFONI.html \
        --toc \
        --toc-depth=3 \
        --css=inc/css/pdf-style.css \
        --standalone \
        --metadata title="Manual Book SIMFONI ARSIP v2.2"
    
    echo "✅ HTML berhasil dibuat: docs/MANUAL_BOOK_SIMFONI.html"
    
    # Try to create PDF with available engines
    if command -v wkhtmltopdf &> /dev/null; then
        echo "📄 Menggunakan wkhtmltopdf untuk membuat PDF..."
        wkhtmltopdf \
            --page-size A4 \
            --margin-top 2cm \
            --margin-bottom 2cm \
            --margin-left 2cm \
            --margin-right 2cm \
            --enable-local-file-access \
            --encoding UTF-8 \
            docs/MANUAL_BOOK_SIMFONI.html \
            docs/MANUAL_BOOK_SIMFONI.pdf
        
        if [ $? -eq 0 ]; then
            echo "✅ PDF berhasil dibuat: docs/MANUAL_BOOK_SIMFONI.pdf"
        else
            echo "❌ Gagal membuat PDF dengan wkhtmltopdf"
        fi
    
    elif command -v google-chrome &> /dev/null || command -v chromium-browser &> /dev/null || [ -f "/Applications/Google Chrome.app/Contents/MacOS/Google Chrome" ]; then
        echo "📄 Menggunakan Chrome/Chromium untuk membuat PDF..."
        
        # Detect Chrome executable
        if command -v google-chrome &> /dev/null; then
            CHROME_CMD="google-chrome"
        elif command -v chromium-browser &> /dev/null; then
            CHROME_CMD="chromium-browser"
        elif [ -f "/Applications/Google Chrome.app/Contents/MacOS/Google Chrome" ]; then
            CHROME_CMD="/Applications/Google Chrome.app/Contents/MacOS/Google Chrome"
        fi
        
        # Convert HTML to PDF using Chrome headless
        "$CHROME_CMD" \
            --headless \
            --disable-gpu \
            --print-to-pdf=docs/MANUAL_BOOK_SIMFONI.pdf \
            --virtual-time-budget=25000 \
            "file://$(pwd)/docs/MANUAL_BOOK_SIMFONI.html"
        
        if [ -f "docs/MANUAL_BOOK_SIMFONI.pdf" ]; then
            echo "✅ PDF berhasil dibuat: docs/MANUAL_BOOK_SIMFONI.pdf"
            echo "📏 Ukuran: $(ls -lh docs/MANUAL_BOOK_SIMFONI.pdf | awk '{print $5}')"
        else
            echo "❌ Gagal membuat PDF dengan Chrome"
        fi
    
    elif command -v puppeteer &> /dev/null; then
        echo "📄 Menggunakan Puppeteer untuk membuat PDF..."
        # Create a simple Node.js script for PDF generation
        cat > temp_pdf_generator.js << 'EOF'
const puppeteer = require('puppeteer');
const path = require('path');

(async () => {
  const browser = await puppeteer.launch();
  const page = await browser.newPage();
  
  const htmlPath = path.join(__dirname, 'docs/MANUAL_BOOK_SIMFONI.html');
  await page.goto(`file://${htmlPath}`, {waitUntil: 'networkidle0'});
  
  await page.pdf({
    path: 'docs/MANUAL_BOOK_SIMFONI.pdf',
    format: 'A4',
    margin: {
      top: '2cm',
      right: '2cm',
      bottom: '2cm',
      left: '2cm'
    }
  });
  
  await browser.close();
  console.log('✅ PDF berhasil dibuat dengan Puppeteer');
})();
EOF
        
        node temp_pdf_generator.js
        rm temp_pdf_generator.js
    
    else
        echo "⚠️  Tidak ada PDF engine yang tersedia."
        echo "📌 Gunakan salah satu cara berikut untuk membuat PDF:"
        echo ""
        echo "1. Buka docs/MANUAL_BOOK_SIMFONI.html di browser"
        echo "   → Tekan Ctrl+P (Windows/Linux) atau Cmd+P (Mac)"
        echo "   → Pilih 'Save as PDF'"
        echo "   → Simpan sebagai MANUAL_BOOK_SIMFONI.pdf"
        echo ""
        echo "2. Install wkhtmltopdf:"
        echo "   macOS: brew install wkhtmltopdf"
        echo "   Ubuntu: sudo apt-get install wkhtmltopdf"
        echo ""
        echo "3. Install Chrome/Chromium:"
        echo "   macOS: brew install --cask google-chrome"
        echo "   Ubuntu: sudo apt-get install google-chrome-stable"
    fi
    
    if [ $? -eq 0 ]; then
        echo "✅ PDF berhasil dibuat: docs/MANUAL_BOOK_SIMFONI.pdf"
    else
        echo "❌ Gagal membuat PDF dengan pandoc"
    fi

elif command -v markdown-pdf &> /dev/null; then
    echo "✅ markdown-pdf ditemukan, menggunakan markdown-pdf..."
    
    markdown-pdf docs/MANUAL_BOOK_SIMFONI.md \
        --out docs/MANUAL_BOOK_SIMFONI.pdf \
        --css-path inc/css/pdf-style.css \
        --paper-format A4 \
        --paper-orientation portrait \
        --paper-border 2cm
    
    if [ $? -eq 0 ]; then
        echo "✅ PDF berhasil dibuat: docs/MANUAL_BOOK_SIMFONI.pdf"
    else
        echo "❌ Gagal membuat PDF dengan markdown-pdf"
    fi

else
    echo "⚠️  Pandoc atau markdown-pdf tidak ditemukan."
    echo ""
    echo "📥 Instalasi Tool PDF (pilih salah satu):"
    echo ""
    echo "1. Install Pandoc:"
    echo "   macOS: brew install pandoc wkhtmltopdf"
    echo "   Ubuntu: sudo apt-get install pandoc wkhtmltopdf"
    echo "   Windows: Download dari https://pandoc.org/installing.html"
    echo ""
    echo "2. Install markdown-pdf (Node.js):"
    echo "   npm install -g markdown-pdf"
    echo ""
    echo "3. Manual Online Converter:"
    echo "   - Upload file docs/MANUAL_BOOK_SIMFONI.md ke:"
    echo "   - https://www.markdowntopdf.com/"
    echo "   - https://md2pdf.netlify.app/"
    echo "   - https://dillinger.io/ (export ke PDF)"
    echo ""
    echo "📄 File manual tersedia di: docs/MANUAL_BOOK_SIMFONI.md"
fi

echo ""
echo "📚 Manual Book SIMFONI ARSIP v2.2 siap digunakan!"
echo "📁 Lokasi file: docs/"
echo "🌐 Bisa juga dibaca online di GitHub: README.md"
