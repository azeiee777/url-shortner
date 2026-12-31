"""Packs the frames from render-welcome.mjs into resources/mail: one small animation and the four characters.
Usage: python scripts/render-welcome.py <folder with frames>   (needs: pip install pillow numpy)"""
import json
import sys
from pathlib import Path

import numpy as np
from PIL import Image

source, out = Path(sys.argv[1]), Path(__file__).resolve().parent.parent / 'resources/mail'
out.mkdir(parents=True, exist_ok=True)
times = json.loads((source / 'times.json').read_text())
frames = [np.asarray(Image.open(source / f'f{n:02d}.png').convert('RGB')) for n in range(len(times))]

# One palette for the whole animation, with the large flat areas kept exact.
palette = Image.fromarray(np.vstack([frames[0], frames[len(frames) // 2], frames[3]])).quantize(255, kmeans=3, dither=Image.Dither.NONE)
colours = np.array(palette.getpalette()[:765]).reshape(-1, 3)
flat = {}
for colour in [(0xD8, 0xCE, 0xFF), (0x5A, 0x3F, 0xF0), (255, 255, 255)]:
    flat[colour] = int(np.argmin(((colours - colour) ** 2).sum(1)))
    colours[flat[colour]] = colour
table = [int(v) for v in colours.flatten()]
reference = Image.new('P', (1, 1))
reference.putpalette(table)

packed = []
for n, frame in enumerate(frames):
    index = np.array(Image.fromarray(frame).quantize(palette=reference, dither=Image.Dither.FLOYDSTEINBERG))
    for colour, slot in flat.items():
        index[(frame == colour).all(2)] = slot
    # Pixels that did not change keep their old value, so only moving parts are stored again.
    for earlier in [0, n - 1] if n else []:
        same = (frame == frames[earlier]).all(2)
        index[same] = packed[earlier][same]
    packed.append(index)

images = []
for index in packed:
    image = Image.frombytes('P', index.shape[::-1], index.astype('uint8').tobytes())
    image.putpalette(table)
    images.append(image)
# Plays three times, then rests on the first picture. Mail apps without animation show that picture.
images[0].save(out / 'welcome.gif', save_all=True, append_images=images[1:] + [images[0]], duration=times + [100], loop=2, disposal=1, optimize=True)

for file in source.glob('solo-*.png'):
    Image.open(file).convert('RGBA').quantize(128, method=Image.Quantize.FASTOCTREE, dither=Image.Dither.FLOYDSTEINBERG).save(out / (file.stem[5:] + '.png'), optimize=True)
for file in sorted(out.iterdir()):
    print(file.name, f'{file.stat().st_size / 1024:.0f} KB')
