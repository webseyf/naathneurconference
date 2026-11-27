import os
import zipfile
import time

def build_directadmin_dual_zip():
    base_dir = os.path.abspath(".")
    output_zip = os.path.join(base_dir, "naathnuerassembly_directadmin_production.zip")
    
    # Remove existing zip if possible
    if os.path.exists(output_zip):
        try:
            os.remove(output_zip)
            print(f"Removed previous {output_zip}")
        except PermissionError:
            output_zip = os.path.join(base_dir, f"naathnuerassembly_directadmin_prod_{int(time.time())}.zip")
            print(f"Target locked, writing to: {output_zip}")

    # Ensure required framework directories and .gitkeep exist
    framework_dirs = [
        'storage/app',
        'storage/app/public',
        'storage/app/private',
        'storage/framework',
        'storage/framework/cache',
        'storage/framework/cache/data',
        'storage/framework/sessions',
        'storage/framework/views',
        'storage/logs',
        'bootstrap/cache',
        'public/uploads',
        'public/uploads/book_receipts',
    ]
    for d in framework_dirs:
        full_d = os.path.join(base_dir, d)
        os.makedirs(full_d, exist_ok=True)
        gitkeep = os.path.join(full_d, '.gitkeep')
        if not os.path.exists(gitkeep):
            with open(gitkeep, 'w') as f:
                f.write('')

    # Clean local temporary logs and caches before packaging
    for log_file in os.listdir(os.path.join(base_dir, 'storage/logs')):
        if log_file.endswith('.log'):
            try:
                os.remove(os.path.join(base_dir, 'storage/logs', log_file))
            except Exception:
                pass

    # Ensure bootstrap/cache doesn't have stale local config or route cache
    for bc in ['config.php', 'routes-v7.php']:
        bc_path = os.path.join(base_dir, 'bootstrap/cache', bc)
        if os.path.exists(bc_path):
            try:
                os.remove(bc_path)
            except Exception:
                pass

    exclude_dirs = {
        'node_modules',
        '.git',
        '.system_generated',
        '.user_uploaded',
        'tests',
    }

    exclude_files = {
        '.env', # NEVER pack local credentials or secrets
        '.env.backup',
        'naathnuerassembly_directadmin_release.zip',
        'naathnuerassembly_directadmin_production.zip',
        'database.sqlite',
    }

    exclude_exts = {
        '.log',
    }

    start_time = time.time()
    total_files = 0

    print(f"Packaging DirectAdmin production archive -> {output_zip}")

    with zipfile.ZipFile(output_zip, 'w', zipfile.ZIP_DEFLATED, compresslevel=6) as zip_file:
        
        # 1. Package the `laravel/` application root
        for root, dirs, files in os.walk(base_dir):
            rel_root = os.path.relpath(root, base_dir)
            parts = rel_root.split(os.sep) if rel_root != '.' else []

            # Skip excluded dirs
            if any(p in exclude_dirs for p in parts):
                continue

            # Skip temp session / cache contents, but ALWAYS keep .gitkeep so folder exists!
            is_cache_or_session = (
                ('storage' in parts and 'framework' in parts and ('sessions' in parts or 'cache' in parts or 'views' in parts))
                or ('bootstrap' in parts and 'cache' in parts)
            )

            for f in files:
                if f in exclude_files:
                    continue
                if f.endswith('.zip'):
                    continue
                _, ext = os.path.splitext(f)
                if ext in exclude_exts and not f.startswith('.'):
                    continue

                if is_cache_or_session and f != '.gitkeep' and f != '.gitignore':
                    # Only skip temporary session/view cache files; keep .gitkeep
                    continue

                abs_file = os.path.join(root, f)
                rel_file = os.path.relpath(abs_file, base_dir)

                # Store inside `laravel/` folder in ZIP
                zip_path_laravel = os.path.join('laravel', rel_file).replace('\\', '/')
                zip_file.write(abs_file, zip_path_laravel)
                total_files += 1

        # 2. Package the `public_html/` web directory
        public_dir = os.path.join(base_dir, 'public')
        for root, dirs, files in os.walk(public_dir):
            rel_root = os.path.relpath(root, public_dir)
            parts = rel_root.split(os.sep) if rel_root != '.' else []

            for f in files:
                if f in exclude_files or f.endswith('.zip'):
                    continue
                _, ext = os.path.splitext(f)
                if ext in exclude_exts and not f.startswith('.'):
                    continue

                abs_file = os.path.join(root, f)
                rel_public_file = os.path.relpath(abs_file, public_dir)

                # Store inside `public_html/` folder in ZIP
                zip_path_public = os.path.join('public_html', rel_public_file).replace('\\', '/')
                zip_file.write(abs_file, zip_path_public)
                total_files += 1

        # 3. Add deployment guide to the root of ZIP
        guide_content = """========================================================================
NAATH NUER LEADERSHIP GLOBAL ASSEMBLY - DIRECTADMIN DEPLOYMENT GUIDE
Domain: naathnuerassembly.com
========================================================================

STRUCTURE IN THIS ARCHIVE:
- /laravel/     -> Upload/extract to: domains/naathnuerassembly.com/laravel/
- /public_html/ -> Upload/extract to: domains/naathnuerassembly.com/public_html/

QUICK DEPLOYMENT STEPS:
1. Open DirectAdmin File Manager and navigate to:
   domains/naathnuerassembly.com/

2. Upload and Extract this ZIP file directly in domains/naathnuerassembly.com/
   This will automatically populate:
   - domains/naathnuerassembly.com/laravel/
   - domains/naathnuerassembly.com/public_html/

3. Configure Environment (.env):
   In domains/naathnuerassembly.com/laravel/:
   - Copy or rename `.env.example` to `.env`
   - Update your MySQL credentials:
     DB_DATABASE=naathnky_naath_db
     DB_USERNAME=your_db_username
     DB_PASSWORD=your_db_password
   - Note: A secure APP_KEY is already pre-configured in .env.example!

4. Import Database in phpMyAdmin:
   - In DirectAdmin -> MySQL Management -> phpMyAdmin
   - Select your database (naathnky_naath_db)
   - Click "Import" -> choose `domains/naathnuerassembly.com/laravel/database/naathnuerassembly_mysql.sql`
   - Click "Go" / "Import"

5. Permissions (Important):
   Ensure the following directories inside `laravel/` have 775 or 777 permissions:
   - laravel/storage/ (and all subfolders)
   - laravel/bootstrap/cache/
   - public_html/uploads/

6. PHP Version:
   In DirectAdmin -> "PHP Version Selector", ensure PHP 8.2 or 8.3 is active.

That's it! Your website will load cleanly at https://www.naathnuerassembly.com without 500 errors.
========================================================================
"""
        zip_file.writestr("DEPLOYMENT_INSTRUCTIONS.txt", guide_content)
        zip_file.writestr("laravel/DEPLOYMENT_INSTRUCTIONS.txt", guide_content)

    elapsed = time.time() - start_time
    size_mb = os.path.getsize(output_zip) / (1024 * 1024)
    print("==================================================")
    print(f"SUCCESS: DirectAdmin Dual-Structure ZIP Created!")
    print(f"Archive Path: {output_zip}")
    print(f"Total Files Packaged: {total_files}")
    print(f"Package Size: {size_mb:.2f} MB")
    print(f"Time Taken: {elapsed:.2f} seconds")
    print("==================================================")

if __name__ == '__main__':
    build_directadmin_dual_zip()

