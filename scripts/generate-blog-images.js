import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';
import { createCanvas } from 'canvas';

// Get __dirname equivalent in ES modules
const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

// Create blog directory if it doesn't exist
const blogDir = path.join(__dirname, '../public/blog');
if (!fs.existsSync(blogDir)) {
    fs.mkdirSync(blogDir, { recursive: true });
}

// Blog post images to generate
const images = [
    {
        name: 'digital-transformation.jpg',
        text: 'Digital Transformation',
        bgColor: '#4F46E5',
    },
    {
        name: 'dealership-efficiency.jpg',
        text: 'Dealership Efficiency',
        bgColor: '#10B981',
    },
    {
        name: 'inventory-management.jpg',
        text: 'Inventory Management',
        bgColor: '#F59E0B',
    },
    {
        name: 'market-trends.jpg',
        text: 'Market Trends',
        bgColor: '#EC4899',
    },
    {
        name: 'customer-experience.jpg',
        text: 'Customer Experience',
        bgColor: '#6366F1',
    },
    {
        name: 'ai-dealership.jpg',
        text: 'AI in Dealerships',
        bgColor: '#8B5CF6',
    },
];

// Create an 800x400 canvas for each blog post image
const width = 800;
const height = 400;

images.forEach(({ name, text, bgColor }) => {
    const canvas = createCanvas(width, height);
    const ctx = canvas.getContext('2d');

    // Draw gradient background
    const gradient = ctx.createLinearGradient(0, 0, width, height);
    gradient.addColorStop(0, bgColor);
    gradient.addColorStop(1, '#000000');
    ctx.fillStyle = gradient;
    ctx.fillRect(0, 0, width, height);

    // Add some design elements
    ctx.strokeStyle = 'rgba(255, 255, 255, 0.1)';
    ctx.lineWidth = 2;
    for (let i = 0; i < 5; i++) {
        ctx.beginPath();
        ctx.moveTo(0, height * (i / 5));
        ctx.lineTo(width, height * (i / 5));
        ctx.stroke();
    }

    // Draw text
    ctx.fillStyle = '#FFFFFF';
    ctx.font = 'bold 48px Inter, system-ui, sans-serif';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText(text, width / 2, height / 2);

    // Save the image
    const buffer = canvas.toBuffer('image/png');
    fs.writeFileSync(path.join(blogDir, name), buffer);
    console.log(`Generated ${name}`);
});

console.log('All blog images generated successfully!');
