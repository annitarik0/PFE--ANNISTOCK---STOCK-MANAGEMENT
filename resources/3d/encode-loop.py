import bpy, sys, os, glob
argv = sys.argv[sys.argv.index("--") + 1:]
frames_dir, out, fmt = argv[0], argv[1], argv[2]
files = sorted(glob.glob(os.path.join(frames_dir, "f_*.png")))
sc = bpy.context.scene
sc.sequence_editor_create()
ed = sc.sequence_editor
coll = ed.strips if hasattr(ed, "strips") else ed.sequences
strip = coll.new_image(name="loop", filepath=files[0], channel=1, frame_start=1)
for f in files[1:]:
    strip.elements.append(os.path.basename(f))
sc.frame_start = 1; sc.frame_end = len(files); sc.render.fps = 24
w, h = argv[3], argv[4]
sc.render.resolution_x, sc.render.resolution_y = int(w), int(h); sc.render.resolution_percentage = 100
r = sc.render
if hasattr(r.image_settings, 'media_type'): r.image_settings.media_type = 'VIDEO'
r.image_settings.file_format = 'FFMPEG'
ff = r.ffmpeg
print("formats", [i.identifier for i in type(ff).bl_rna.properties['format'].enum_items])
print("codecs", [i.identifier for i in type(ff).bl_rna.properties['codec'].enum_items])
if fmt == "mp4":
    ff.format = 'MPEG4'; ff.codec = 'H264'
else:
    ff.format = 'WEBM'; ff.codec = next(c for c in ('VP9', 'WEBM') if c in [i.identifier for i in type(ff).bl_rna.properties['codec'].enum_items])
ff.constant_rate_factor = 'HIGH' if 'HIGH' in [i.identifier for i in type(ff).bl_rna.properties['constant_rate_factor'].enum_items] else ff.constant_rate_factor
ff.ffmpeg_preset = 'BEST' if fmt == 'mp4' else ff.ffmpeg_preset
ff.gopsize = 24
ff.audio_codec = 'NONE'
sc.view_settings.view_transform = 'Standard'
r.filepath = out
r.use_file_extension = False
bpy.ops.render.render(animation=True)
print("ENCODED", out)
