# 3D sign-in scene

`login-scene.py` builds the sign-in stage scene in Blender (EEVEE) and renders it; `encode-loop.py` turns the frames into the web loops.

There are two loops of the same scene:

- **Wide** (desktop, 16:9): the sign-in card floats over its right side. `ASPECT=wide` adds the extra pieces on the right and shifts the camera.
- **Tall** (phones, 4:5): the scene sits above the card.

```
# wide
ASPECT=wide PCT=80 SAMPLES=48 blender -b --factory-startup -P login-scene.py -- anim C:/path/wide/f_
blender -b --factory-startup -P encode-loop.py -- C:/path/wide public/media/login-wide.mp4 mp4 1536 864
blender -b --factory-startup -P encode-loop.py -- C:/path/wide public/media/login-wide.webm webm 1536 864

# tall
PCT=80 SAMPLES=48 blender -b --factory-startup -P login-scene.py -- anim C:/path/tall/f_
blender -b --factory-startup -P encode-loop.py -- C:/path/tall public/media/login-loop.mp4 mp4 960 1200
blender -b --factory-startup -P encode-loop.py -- C:/path/tall public/media/login-loop.webm webm 960 1200
```

The posters (`login-wide-poster.webp`, `login-poster.webp`) are frame 1 of each loop. `resources/js/app.js` picks the loop for the screen width.
