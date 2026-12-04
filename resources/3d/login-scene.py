import bpy, bmesh, math, sys, os
from mathutils import Vector, Euler

argv = sys.argv[sys.argv.index("--") + 1:] if "--" in sys.argv else []
MODE = argv[0] if argv else "still"          # still | anim
OUT = argv[1] if len(argv) > 1 else "//out"
WIDE = os.environ.get("ASPECT") == "wide"
RES = (1920, 1080) if WIDE else (1200, 1500)
FRAMES = 120                                  # 5 s loop at 24 fps

bpy.ops.wm.read_factory_settings(use_empty=True)
sc = bpy.context.scene

def hexrgb(h, a=1.0):
    h = h.lstrip('#'); c = [int(h[i:i+2], 16) / 255 for i in (0, 2, 4)]
    c = [x / 12.92 if x <= 0.04045 else ((x + 0.055) / 1.055) ** 2.4 for x in c]
    return (*c, a)

def mat(name, color, rough=0.55, metal=0.0, coat=0.0, sss=0.0, emit=None):
    m = bpy.data.materials.new(name); m.use_nodes = True
    b = next(n for n in m.node_tree.nodes if n.type == "BSDF_PRINCIPLED")
    b.inputs["Base Color"].default_value = hexrgb(color)
    b.inputs["Roughness"].default_value = rough
    b.inputs["Metallic"].default_value = metal
    for key in ("Coat Weight",):
        if key in b.inputs: b.inputs[key].default_value = coat
    if "Coat Roughness" in b.inputs: b.inputs["Coat Roughness"].default_value = 0.08
    if sss and "Subsurface Weight" in b.inputs:
        b.inputs["Subsurface Weight"].default_value = sss
        b.inputs["Subsurface Radius"].default_value = (0.4, 0.25, 0.2)
    if emit:
        b.inputs["Emission Color"].default_value = hexrgb(emit[0]); b.inputs["Emission Strength"].default_value = emit[1]
    return m

BG = "#F4F3F0"
M_clay   = mat("clay", "#ECE7E0", 0.62, sss=0.05)
M_clay2  = mat("clay2", "#E2DBD1", 0.6, sss=0.05)
M_orange = mat("orange", "#E0561C", 0.28, coat=1.0)
M_ink    = mat("ink", "#17171A", 0.35, coat=0.6)
M_tape   = mat("tape", "#D9CFC1", 0.4)
M_white  = mat("white", "#FBFAF8", 0.45)
M_floor  = mat("floor", "#EAE4DB", 0.8)

def rbox(name, size, loc, m, bevel=0.06, rot=(0, 0, 0)):
    bpy.ops.mesh.primitive_cube_add(size=1, location=loc, rotation=rot)
    o = bpy.context.object; o.name = name; o.scale = size
    bpy.ops.object.transform_apply(location=False, rotation=False, scale=True)
    bv = o.modifiers.new("bevel", "BEVEL"); bv.width = bevel; bv.segments = 5; bv.limit_method = 'ANGLE'
    o.data.materials.append(m)
    bpy.ops.object.shade_smooth()
    return o

def parcel(name, size, loc, m, rot=(0, 0, 0), tape=True):
    o = rbox(name, size, loc, m, bevel=min(size) * 0.08, rot=rot)
    if tape:
        t = rbox(name + "_tape", (size[0] * 0.22, size[1] + 0.004, size[2] + 0.004), (0, 0, 0), M_tape, bevel=0.004)
        t.parent = o; t.location = (0, 0, 0)
    return o

# --- studio sweep (floor that curves up into a wall)
bm = bmesh.new()
R = 3.0
arc = [(3 + R * math.sin(math.radians(90 * i / 24)), R - R * math.cos(math.radians(90 * i / 24))) for i in range(25)]
pts = [(0, -12, 0)] + [(0, y, z) for y, z in arc] + [(0, 3 + R, 14)]
verts_l = [bm.verts.new((-14, y, z)) for _, y, z in pts]
verts_r = [bm.verts.new((14, y, z)) for _, y, z in pts]
for i in range(len(pts) - 1):
    bm.faces.new((verts_l[i], verts_r[i], verts_r[i + 1], verts_l[i + 1]))
me = bpy.data.meshes.new("sweep"); bm.to_mesh(me); bm.free()
sweep = bpy.data.objects.new("sweep", me); sc.collection.objects.link(sweep)
sweep.data.materials.append(M_floor)
for p in sweep.data.polygons: p.use_smooth = True

# --- composition
# pedestal (rounded cylinder)
bpy.ops.mesh.primitive_cylinder_add(vertices=96, radius=1.55, depth=0.5, location=(0.2, 0.4, 0.25))
ped = bpy.context.object; ped.name = "pedestal"
b = ped.modifiers.new("bevel", "BEVEL"); b.width = 0.08; b.segments = 6
ped.data.materials.append(M_white); bpy.ops.object.shade_smooth()

stack = [
    parcel("p1", (1.15, 0.95, 0.8), (-0.25, 0.55, 0.9), M_clay, rot=(0, 0, math.radians(-8))),
    parcel("p2", (0.95, 0.8, 0.65), (0.75, 0.25, 0.83), M_clay2, rot=(0, 0, math.radians(14))),
    parcel("p3", (0.8, 0.7, 0.55), (-0.15, 0.6, 1.585), M_clay2, rot=(0, 0, math.radians(6))),
    parcel("p4", (0.55, 0.5, 0.42), (0.75, 0.3, 1.37), M_clay, rot=(0, 0, math.radians(-12))),
]

# floating hero box: glossy orange with an ANNISTOCK "A"
hero = rbox("hero", (1.0, 1.0, 1.0), (1.35, -0.55, 2.75), M_orange, bevel=0.14)
bpy.ops.object.text_add(location=(0, 0, 0))
txt = bpy.context.object; txt.name = "heroA"
txt.data.body = "A"
for fp in ("C:/Windows/Fonts/segoeuib.ttf", "C:/Windows/Fonts/arialbd.ttf"):
    if os.path.exists(fp):
        txt.data.font = bpy.data.fonts.load(fp); break
txt.data.size = 0.72; txt.data.extrude = 0.025; txt.data.align_x = 'CENTER'; txt.data.align_y = 'CENTER'
txt.data.bevel_depth = 0.006
txt.data.materials.append(M_white)
txt.parent = hero; txt.rotation_euler = (math.radians(90), 0, 0); txt.location = (0, -0.5, 0)

# floating ink box and small parcels
ink = rbox("ink", (0.34, 0.34, 0.34), (1.95, 0.55, 1.55), M_ink, bevel=0.06)
f1 = parcel("f1", (0.38, 0.32, 0.28), (-1.15, -1.25, 1.2), M_clay)
f2 = parcel("f2", (0.5, 0.42, 0.38), (0.24, -4.45, 1.73), M_clay, rot=(0, 0, math.radians(25)))


M_glass = bpy.data.materials.new("glass"); M_glass.use_nodes = True
gb = next(n for n in M_glass.node_tree.nodes if n.type == "BSDF_PRINCIPLED")
gb.inputs["Base Color"].default_value = hexrgb("#FFE6D8")
gb.inputs["Roughness"].default_value = 0.06
gb.inputs["Transmission Weight"].default_value = 1.0
gb.inputs["IOR"].default_value = 1.45
for attr, val in (("surface_render_method", "DITHERED"), ("use_raytrace_refraction", True), ("use_screen_refraction", True), ("thickness_mode", "SLAB")):
    if hasattr(M_glass, attr): setattr(M_glass, attr, val)
print("glass attrs", [a for a in dir(M_glass) if "refr" in a or "render_method" in a or "thickness" in a])
glass_cube = rbox("glass", (0.7, 0.7, 0.7), (-1.35, -0.75, 2.45), M_glass, bevel=0.1, rot=(math.radians(12), math.radians(20), math.radians(30)))

# little order "chips" (discs) floating
def disc(name, r, loc, m):
    bpy.ops.mesh.primitive_cylinder_add(vertices=64, radius=r, depth=r * 0.28, location=loc, rotation=(math.radians(70), 0, 0))
    o = bpy.context.object; o.name = name
    bb = o.modifiers.new("bevel", "BEVEL"); bb.width = r * 0.1; bb.segments = 4
    o.data.materials.append(m); bpy.ops.object.shade_smooth(); return o
c1 = disc("c1", 0.17, (0.2, -1.5, 3.25), M_orange)
c2 = disc("c2", 0.12, (1.75, -1.6, 1.35), M_white)


# Widescreen: a few soft pieces on the right, where the sign-in card floats.
if WIDE:
    r1 = parcel("r1", (0.6, 0.5, 0.45), (4.6, 1.6, 0.95), M_clay2, rot=(0, 0, math.radians(-18)))
    r2 = disc("r2", 0.2, (3.7, 0.9, 3.0), M_orange)
    r3 = rbox("r3", (0.45, 0.45, 0.45), (5.3, 0.4, 2.3), M_glass, bevel=0.08, rot=(math.radians(20), math.radians(10), math.radians(35)))
    r4 = rbox("r4", (0.28, 0.28, 0.28), (3.4, -0.4, 1.4), M_ink, bevel=0.05, rot=(math.radians(15), 0, math.radians(20)))
    EXTRA = [(r1, 0.07, 8, 0.6), (r2, 0.1, 22, 2.9), (r3, 0.12, 16, 4.1), (r4, 0.09, 18, 5.3)]
else:
    EXTRA = []

# --- animation: seamless bob + sway over FRAMES
sc.frame_start = 1; sc.frame_end = FRAMES; sc.render.fps = 24
def animate(o, amp_z, amp_rot, phase, spin=0.0):
    base_loc = o.location.copy(); base_rot = o.rotation_euler.copy()
    for f in range(1, FRAMES + 1, 4):
        t = (f - 1) / FRAMES * 2 * math.pi
        o.location = base_loc + Vector((0, 0, amp_z * math.sin(t + phase)))
        o.rotation_euler = (base_rot.x + amp_rot * 0.5 * math.sin(t + phase + 1.0),
                            base_rot.y + amp_rot * 0.35 * math.cos(t + phase),
                            base_rot.z + amp_rot * math.sin(t + phase) + spin * (f - 1) / FRAMES)
        o.keyframe_insert("location", frame=f); o.keyframe_insert("rotation_euler", frame=f)
    o.location = base_loc; o.rotation_euler = base_rot
    o.keyframe_insert("location", frame=FRAMES + 1); o.keyframe_insert("rotation_euler", frame=FRAMES + 1)
hero.rotation_euler = (math.radians(8), math.radians(-6), math.radians(-24))
animate(hero, 0.14, math.radians(7), 0.0)
animate(ink, 0.11, math.radians(18), 1.7, spin=0)
animate(glass_cube, 0.12, math.radians(14), 0.9)
animate(f1, 0.08, math.radians(10), 3.1)
animate(f2, 0.1, math.radians(16), 4.4)
animate(c1, 0.09, math.radians(20), 2.2)
animate(c2, 0.07, math.radians(25), 5.0)
for o, az, ar, ph in EXTRA: animate(o, az, math.radians(ar), ph)
for o in [hero, ink, f1, f2, c1, c2, glass_cube] + [e[0] for e in EXTRA]:
    if o.animation_data and o.animation_data.action:
        try:
            for fc in o.animation_data.action.fcurves:
                for k in fc.keyframe_points: k.interpolation = 'BEZIER'
                m = fc.modifiers.new('CYCLES')
        except Exception as e:
            print("fcurve note:", e)

# --- lights
def area(name, loc, rot, size, power, color="#FFFFFF"):
    l = bpy.data.lights.new(name, 'AREA'); l.size = size; l.energy = power; l.color = hexrgb(color)[:3]
    o = bpy.data.objects.new(name, l); sc.collection.objects.link(o); o.location = loc; o.rotation_euler = rot; return o
area("key", (-4.5, -3.5, 6.0), (math.radians(45), 0, math.radians(-50)), 2.0, 2600, "#FFF1E2")
area("fill", (5.0, -5.0, 3.0), (math.radians(70), 0, math.radians(45)), 6, 420, "#F2F4FF")
area("rim", (3.0, 4.0, 5.0), (math.radians(-45), 0, math.radians(150)), 3, 450, "#FFC9A8")

sun = bpy.data.lights.new("sun", 'SUN'); sun.energy = 4.0; sun.angle = math.radians(9); sun.color = hexrgb("#FFF0DE")[:3]
so = bpy.data.objects.new("sun", sun); sc.collection.objects.link(so); so.rotation_euler = (math.radians(50), math.radians(-28), math.radians(-35))
w = bpy.data.worlds.new("w"); sc.world = w; w.use_nodes = True
bgn = next(n for n in w.node_tree.nodes if n.type == "BACKGROUND")
bgn.inputs["Color"].default_value = hexrgb(BG); bgn.inputs["Strength"].default_value = 0.22

# --- camera
cam_d = bpy.data.cameras.new("cam"); cam_d.lens = float(os.environ.get("LENS", "32" if WIDE else "52"))
cam = bpy.data.objects.new("cam", cam_d); sc.collection.objects.link(cam); sc.camera = cam
SHIFT = float(os.environ.get("SHIFT", "1.35" if WIDE else "0"))
cam.location = (1.4 + SHIFT, -7.6, 3.1)
target = Vector((0.25 + SHIFT, 0.0, 1.65))
cam.rotation_euler = (target - cam.location).to_track_quat('-Z', 'Y').to_euler()
cam_d.dof.use_dof = True; cam_d.dof.focus_distance = (target - cam.location).length; cam_d.dof.aperture_fstop = 1.1

# --- render settings
engines = [i.identifier for i in bpy.types.RenderSettings.bl_rna.properties["engine"].enum_items]
print("engines", engines)
eng = os.environ.get("ENGINE", "EEVEE")
pick = next((e for e in engines if eng in e), engines[0])
sc.render.engine = pick
print("using", pick)
if "CYCLES" in pick:
    sc.cycles.samples = int(os.environ.get("SAMPLES", "48")); sc.cycles.use_denoising = True
else:
    try:
        ee = sc.eevee
        ee.taa_render_samples = int(os.environ.get("SAMPLES", "64"))
        for attr, val in (("use_raytracing", True), ("use_shadows", True), ("use_gtao", True), ("use_fast_gi", True)):
            if hasattr(ee, attr): setattr(ee, attr, val)
        print("eevee attrs", [a for a in dir(ee) if "ray" in a or "gi" in a.lower()][:30])
    except Exception as e: print("eevee cfg", e)
sc.render.resolution_x, sc.render.resolution_y = RES
sc.render.resolution_percentage = int(os.environ.get("PCT", "100"))
sc.view_settings.view_transform = 'AgX' if 'AgX' in [i.identifier for i in bpy.types.ColorManagedViewSettings.bl_rna.properties['view_transform'].enum_items] else 'Filmic'
print('looks', [i.identifier for i in bpy.types.ColorManagedViewSettings.bl_rna.properties['look'].enum_items])
try: sc.view_settings.look = 'AgX - Medium High Contrast'
except Exception: pass
sc.render.film_transparent = False

bpy.ops.wm.save_as_mainfile(filepath=os.path.join(os.path.dirname(OUT) or ".", "annistock_login.blend"))
if MODE == "still":
    sc.frame_set(int(os.environ.get("FRAME", "1")))
    sc.render.image_settings.file_format = 'PNG'
    sc.render.filepath = OUT
    bpy.ops.render.render(write_still=True)
else:
    sc.render.image_settings.file_format = 'PNG'
    sc.render.filepath = OUT
    bpy.ops.render.render(animation=True)
print("DONE")
