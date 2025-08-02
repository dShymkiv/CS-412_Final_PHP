#!/bin/bash

# Improved Copy Images Script
# Supports multiple file extensions and better error handling

echo "📁 Copying images to public/images/..."

# Create images directory if it doesn't exist
mkdir -p public/images

# Function to copy image with multiple extensions
copy_image() {
    local base_name=$1
    local target_name=$2
    
    # Try different extensions
    for ext in jpeg jpg png gif; do
        if [ -f "images/${base_name}.${ext}" ]; then
            cp "images/${base_name}.${ext}" "public/images/${target_name}.${ext}"
            echo "✅ Copied: ${base_name}.${ext} -> ${target_name}.${ext}"
            return 0
        fi
    done
    
    echo "⚠️  Not found: images/${base_name}.[jpeg/jpg/png/gif]"
    return 1
}

# Copy images with flexible naming
copy_image "bandages" "bandages"
copy_image "Bandages" "bandages"
copy_image "thermometer" "Thermometer"
copy_image "Thermometer" "Thermometer"
copy_image "omega3" "Omega-3"
copy_image "Omega-3" "Omega-3"
copy_image "surgical_mask" "Surgical_Mask"
copy_image "Surgical_Mask" "Surgical_Mask"

echo ""
echo "📋 Checking copied files:"
if [ -d "public/images" ] && [ "$(ls -A public/images)" ]; then
    ls -la public/images/
else
    echo "No files found in public/images/"
fi

echo ""
echo "🌐 You can now view products at: http://localhost:8000/products.php"
echo ""
echo "💡 If images are still not showing, you can:"
echo "   1. Copy your images manually to public/images/"
echo "   2. Or use external URLs: php database/update_product_images_v2.php" 