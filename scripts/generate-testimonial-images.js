import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';
import { createCanvas } from 'canvas';

// Get __dirname equivalent in ES modules
const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

// Create testimonials directory if it doesn't exist
const testimonialDir = path.join(__dirname, '../public/testimonials');
if (!fs.existsSync(testimonialDir)) {
    fs.mkdirSync(testimonialDir, { recursive: true });
}

// List of testimonial names and their initials
const testimonials = [
    { name: 'sarah', initials: 'SJ', bgColor: '#4F46E5', textColor: '#FFFFFF' },
    { name: 'michael', initials: 'MC', bgColor: '#10B981', textColor: '#FFFFFF' },
    { name: 'david', initials: 'DS', bgColor: '#F59E0B', textColor: '#FFFFFF' },
    { name: 'emily', initials: 'ER', bgColor: '#EC4899', textColor: '#FFFFFF' },
    { name: 'james', initials: 'JW', bgColor: '#6366F1', textColor: '#FFFFFF' },
    { name: 'lisa', initials: 'LC', bgColor: '#8B5CF6', textColor: '#FFFFFF' }
];

// Create a 200x200 canvas for each testimonial
const size = 200;
testimonials.forEach(({ name, initials, bgColor, textColor }) => {
    const canvas = createCanvas(size, size);
    const ctx = canvas.getContext('2d');

    // Draw background
    ctx.fillStyle = bgColor;
    ctx.fillRect(0, 0, size, size);

    // Draw initials
    ctx.fillStyle = textColor;
    ctx.font = 'bold 80px Inter, system-ui, sans-serif';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText(initials, size / 2, size / 2);

    // Save the image
    const buffer = canvas.toBuffer('image/png');
    fs.writeFileSync(path.join(testimonialDir, `${name}.jpg`), buffer);
    console.log(`Generated ${name}.jpg`);
});

console.log('All testimonial images generated successfully!');
