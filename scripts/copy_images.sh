#!/bin/bash

# Copy Images Script
# Automatically copies images from images/ folder to public/images/

echo "📁 Copying images to public/images/..."

# Create images directory if it doesn't exist
mkdir -p public/images

# Copy images if they exist
if [ -f "images/bandages.jpeg" ]; then
    cp images/bandages.jpeg public/images/
    echo "✅ Copied: bandages.jpeg"
else
    echo "⚠️  Not found: images/bandages.jpeg"
fi

if [ -f "images/Thermometer.jpeg" ]; then
    cp images/Thermometer.jpeg public/images/
    echo "✅ Copied: Thermometer.jpeg"
else
    echo "⚠️  Not found: images/Thermometer.jpeg"
fi

if [ -f "images/Omega-3.jpeg" ]; then
    cp images/Omega-3.jpeg public/images/
    echo "✅ Copied: Omega-3.jpeg"
else
    echo "⚠️  Not found: images/Omega-3.jpeg"
fi

if [ -f "images/Surgical_Mask.jpeg" ]; then
    cp images/Surgical_Mask.jpeg public/images/
    echo "✅ Copied: Surgical_Mask.jpeg"
else
    echo "⚠️  Not found: images/Surgical_Mask.jpeg"
fi

echo ""
echo "📋 Checking copied files:"
ls -la public/images/ 2>/dev/null || echo "No files found in public/images/"

echo ""
echo "🌐 You can now view products at: http://localhost:8000/products.php" 