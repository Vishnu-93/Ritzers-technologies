from pathlib import Path
import math

import imageio.v2 as imageio
import numpy as np
from PIL import Image, ImageDraw, ImageFont


ROOT = Path(__file__).resolve().parents[1]
OUTPUT = ROOT / "assets" / "video" / "ritzers-brand-film.mp4"
POSTER = ROOT / "assets" / "images" / "ritzers-film-poster.jpg"
LOGO = ROOT / "assets" / "images" / "ritzers-logo.png"
WIDTH, HEIGHT, FPS = 1280, 720, 24
DURATION = 12
TOTAL_FRAMES = FPS * DURATION
BG = (245, 240, 234)
INK = (24, 22, 32)
ORANGE = (254, 90, 53)
LILAC = (221, 216, 251)
MINT = (217, 238, 229)
WHITE = (255, 253, 251)
FONT_REGULAR = r"C:\Windows\Fonts\segoeui.ttf"
FONT_BOLD = r"C:\Windows\Fonts\segoeuib.ttf"


def font(size, bold=False):
    path = FONT_BOLD if bold else FONT_REGULAR
    return ImageFont.truetype(path, size)


def centered(draw, text, y, typeface, fill=INK):
    box = draw.textbbox((0, 0), text, font=typeface)
    draw.text(((WIDTH - (box[2] - box[0])) / 2, y), text, font=typeface, fill=fill)


def rounded(draw, box, radius, fill, outline=None, width=1):
    draw.rounded_rectangle(box, radius=radius, fill=fill, outline=outline, width=width)


def make_frame(frame_number):
    image = Image.new("RGB", (WIDTH, HEIGHT), BG)
    draw = ImageDraw.Draw(image)
    scene = min(frame_number // (FPS * 2), 5)
    progress = (frame_number % (FPS * 2)) / (FPS * 2)
    bob = int(math.sin(progress * math.tau) * 12)

    # Brand mark stays in the same position through each chapter.
    logo = Image.open(LOGO).convert("RGBA")
    logo.thumbnail((212, 70), Image.Resampling.LANCZOS)
    image.paste(logo, (82, 42), logo)
    draw.text((1080, 58), "CREATIVE STUDIO  /  2026", font=font(14, True), fill=INK)

    if scene == 0:
        rounded(draw, (110, 180, 1170, 610), 34, WHITE, INK, 2)
        draw.ellipse((150 + bob, 262, 246 + bob, 358), fill=ORANGE)
        draw.text((280, 238), "YOUR VISION.", font=font(82, True), fill=INK)
        draw.text((280, 330), "OUR CREATION.", font=font(82, True), fill=ORANGE)
        draw.text((284, 452), "Thoughtful design for businesses ready to grow.", font=font(27), fill=INK)
        rounded(draw, (920, 478, 1085, 540), 31, LILAC)
        centered_in(draw, "MADE FOR YOU", (920, 478, 1085, 540), font(15, True), INK)
    elif scene == 1:
        centered(draw, "WEBSITES", 162, font(66, True))
        centered(draw, "Built around your business.", 238, font(31), (111, 107, 119))
        rounded(draw, (225, 340, 1055, 590), 23, WHITE, INK, 3)
        rounded(draw, (225, 340, 1055, 385), 22, INK)
        for x, color in [(253, ORANGE), (279, (245, 217, 120)), (305, MINT)]:
            draw.ellipse((x, 356, x + 12, 368), fill=color)
        rounded(draw, (275, 425, 635, 555), 20, LILAC)
        draw.text((316, 452), "A clearer", font=font(36, True), fill=INK)
        draw.text((316, 494), "online home.", font=font(36, True), fill=INK)
        rounded(draw, (690, 430, 970, 455), 12, (232, 227, 220))
        rounded(draw, (690, 477, 930, 495), 9, MINT)
        rounded(draw, (690, 516, 870, 534), 9, ORANGE)
    elif scene == 2:
        centered(draw, "LOGOS & IDENTITY", 162, font(61, True))
        centered(draw, "A look that feels unmistakably yours.", 238, font(28), (111, 107, 119))
        rounded(draw, (315, 335, 965, 590), 34, LILAC, INK, 2)
        draw.ellipse((425, 382, 567, 524), fill=ORANGE)
        draw.text((594, 372), "Be remembered.", font=font(48, True), fill=INK)
        draw.text((599, 440), "A distinct identity, made to last.", font=font(22), fill=INK)
        draw.text((599, 490), "✳     YOUR BRAND, YOUR WAY", font=font(17, True), fill=INK)
    elif scene == 3:
        centered(draw, "SOCIAL + CONTENT", 162, font(61, True))
        centered(draw, "Good ideas, made ready to share.", 238, font(29), (111, 107, 119))
        cards = [(258, 344, 486, 580, ORANGE), (526, 321, 754, 557, MINT), (794, 344, 1022, 580, LILAC)]
        titles = [("MAKE", "a moment"), ("SHARE", "your story"), ("GROW", "your reach")]
        for (x1, y1, x2, y2, color), (top, bottom) in zip(cards, titles):
            rounded(draw, (x1, y1 + bob, x2, y2 + bob), 28, color, INK, 2)
            draw.text((x1 + 25, y1 + 60 + bob), top, font=font(24, True), fill=INK)
            draw.text((x1 + 25, y1 + 98 + bob), bottom, font=font(24), fill=INK)
            draw.ellipse((x2 - 65, y2 - 66 + bob, x2 - 31, y2 - 32 + bob), fill=INK)
    else:
        rounded(draw, (110, 180, 1170, 610), 34, INK)
        centered(draw, "LET’S MAKE IT HAPPEN.", 272, font(68, True), WHITE)
        centered(draw, "Thoughtful creative work. Made around your business.", 374, font(27), (226, 221, 232))
        rounded(draw, (481, 454, 799, 520), 34, ORANGE)
        centered_in(draw, "START A PROJECT  ↗", (481, 454, 799, 520), font(19, True), INK)

    # Fade gently into and out of each chapter for a polished, quiet loop.
    edge = min(progress, 1 - progress)
    fade = min(1.0, edge / 0.12)
    if fade < 1:
        image = Image.blend(Image.new("RGB", image.size, BG), image, fade)
    return np.asarray(image)


def centered_in(draw, text, box, typeface, fill):
    x1, y1, x2, y2 = box
    bounds = draw.textbbox((0, 0), text, font=typeface)
    text_width = bounds[2] - bounds[0]
    text_height = bounds[3] - bounds[1]
    draw.text((x1 + (x2 - x1 - text_width) / 2, y1 + (y2 - y1 - text_height) / 2 - bounds[1]), text, font=typeface, fill=fill)


OUTPUT.parent.mkdir(parents=True, exist_ok=True)
Image.fromarray(make_frame(FPS)).save(POSTER, quality=90, optimize=True)
with imageio.get_writer(
    OUTPUT,
    fps=FPS,
    codec="libx264",
    quality=8,
    macro_block_size=16,
    ffmpeg_params=["-pix_fmt", "yuv420p", "-movflags", "+faststart"],
) as writer:
    for frame in range(TOTAL_FRAMES):
        writer.append_data(make_frame(frame))

print(f"Created {OUTPUT} ({DURATION}s, {WIDTH}x{HEIGHT}, {FPS}fps)")
print(f"Created {POSTER}")
