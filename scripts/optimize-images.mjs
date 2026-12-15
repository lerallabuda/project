import { copyFile, mkdir, readdir } from 'node:fs/promises';
import path from 'node:path';
import sharp from 'sharp';

const project = process.cwd();
const modul2 = path.resolve(project, '..', 'modul2');
const originals = path.join(modul2, 'original');
const optimized = path.join(modul2, 'optimized');
const publicImages = path.join(project, 'public', 'images');

const WIDTHS = [480, 960, 1536, 1920];
const BG = '#F7F1E8';

await mkdir(optimized, { recursive: true });
await mkdir(publicImages, { recursive: true });

const files = (await readdir(originals)).filter((f) => /\.(png|jpe?g)$/i.test(f));

if (files.length === 0) {
    console.error(`No images found in ${originals}`);
    process.exit(1);
}

const encoders = [
    ['webp', (s) => s.webp({ quality: 88, effort: 5 })],
    ['avif', (s) => s.avif({ quality: 65, chromaSubsampling: '4:4:4' })],
];

for (const file of files) {
    const name = path.parse(file).name;
    const source = path.join(originals, file);
    const { width } = await sharp(source).metadata();

    // стандартные размеры меньше оригинала + сам оригинал (без увеличения)
    const sizes = [...new Set([...WIDTHS.filter((w) => w < width), width])].sort((a, b) => a - b);

    for (const w of sizes) {
        for (const [ext, encode] of encoders) {
            const out = `${name}-${w}.${ext}`;
            await encode(sharp(source).resize({ width: w, withoutEnlargement: true })).toFile(
                path.join(optimized, out),
            );
            await copyFile(path.join(optimized, out), path.join(publicImages, out));
        }
    }
    console.log(`✓ ${file} (${width}px) → ${sizes.join(', ')}`);
}

// иконки PWA и favicon из маскота
const mascot = files.find((f) => path.parse(f).name === 'mascot');

if (mascot) {
    const icons = [
        ['icon-192.png', 192, 0],
        ['icon-512.png', 512, 0],
        ['icon-maskable-512.png', 512, 0.2],
        ['apple-touch-icon.png', 180, 0.08],
        ['favicon-32.png', 32, 0],
    ];

    for (const [name, size, padding] of icons) {
        const inner = Math.round(size * (1 - padding * 2));
        const logo = await sharp(path.join(originals, mascot))
            .resize(inner, inner, { fit: 'contain', background: BG })
            .toBuffer();

        await sharp({ create: { width: size, height: size, channels: 3, background: BG } })
            .composite([{ input: logo }])
            .png()
            .toFile(path.join(publicImages, name));
    }
    console.log('✓ icons');
}