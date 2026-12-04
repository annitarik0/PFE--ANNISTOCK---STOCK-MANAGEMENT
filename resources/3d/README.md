# 3D sign-in scene

`login-scene.py` builds the sign-in stage scene in Blender (EEVEE) and renders it; `encode-loop.py` turns the frames into the web loop.

```
blender -b --factory-startup -P login-scene.py -- anim C:/path/frames/f_
blender -b --factory-startup -P encode-loop.py -- C:/path/frames public/media/login-loop.mp4 mp4 960 1200
blender -b --factory-startup -P encode-loop.py -- C:/path/frames public/media/login-loop.webm webm 960 1200
```

Render with `PCT=80 SAMPLES=48`. The poster (`public/media/login-poster.webp`) is frame 1.
