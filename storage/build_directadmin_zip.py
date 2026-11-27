import os
import zipfile
import time

def build_zip():
    base_dir = os.path.abspath(".")
    output_zip = os.path.join(base_dir, "naathnuerassembly_directadmin_production.zip")
    
    if os.path.exists(output_zip):
        try:
            os.remove(output_zip)
            print(f"Removed previous {output_zip}")
        except PermissionError:
            output_zip = os.path.join(base_dir, "naathnuerassembly_directadmin_production_v2.zip")
            if os.path.exists(output_zip):
                try:
                    os.remove(output_zip)
                except PermissionError:
                    output_zip = os.path.join(base_dir, f"naathnuerassembly_directadmin_prod_{int(time.time())}.zip")
            print(f"File locked, writing to new archive: {output_zip}")

    exclude_dirs = {
        'node_modules',
        '.git',
        '.system_generated',
        '.user_uploaded',
        'tests',
    }

    exclude_files = {
        'naathnuerassembly_directadmin_release.zip',
        'naathnuerassembly_directadmin_production.zip',
    }

    exclude_extensions = {
        '.log',
    }

    start_time = time.time()
    total_files = 0

    print("Building production ZIP package for DirectAdmin...")

    with zipfile.ZipFile(output_zip, 'w', zipfile.ZIP_DEFLATED) as zip_file:
        for root, dirs, files in os.walk(base_dir):
            # Skip excluded directories
            rel_root = os.path.relpath(root, base_dir)
            parts = rel_root.split(os.sep)
            if any(p in exclude_dirs for p in parts):
                continue
            
            # Avoid packing cache or session temp files inside storage
            if 'storage' in parts and 'framework' in parts:
                if 'sessions' in parts or 'cache' in parts or 'views' in parts:
                    continue

            for f in files:
                if f in exclude_files:
                    continue
                _, ext = os.path.splitext(f)
                if ext in exclude_extensions and not f.startswith('.'):
                    continue

                abs_file = os.path.join(root, f)
                rel_file = os.path.relpath(abs_file, base_dir)

                # Skip any zip files
                if f.endswith('.zip'):
                    continue

                zip_file.write(abs_file, rel_file)
                total_files += 1

    elapsed = time.time() - start_time
    size_mb = os.path.getsize(output_zip) / (1024 * 1024)
    print(f"ZIP package created: {output_zip}")
    print(f"Total files: {total_files}")
    print(f"Package Size: {size_mb:.2f} MB")
    print(f"Elapsed Time: {elapsed:.2f} seconds")

if __name__ == '__main__':
    build_zip()

