{
  description = "Development environment untuk project Akademik (Laravel + Filament + Bun)";

  inputs = {
    nixpkgs.url = "github:NixOS/nixpkgs/nixos-unstable";
  };

  outputs =
    { self, nixpkgs }:
    let
      supportedSystems = [
        "x86_64-linux"
        "aarch64-linux"
        "x86_64-darwin"
        "aarch64-darwin"
      ];
      forAllSystems = nixpkgs.lib.genAttrs supportedSystems;
    in
    {
      devShells = forAllSystems (
        system:
        let
          pkgs = import nixpkgs { inherit system; };

          # PHP 8.5 sesuai environment proyek (AGENTS.md) dan didukung Laravel 13 (PHP ^8.3)
          php = pkgs.php85.buildEnv {
            extensions =
              {
                all,
                enabled,
                ...
              }:
              enabled
              ++ (with all; [
                bcmath
                curl
                dom
                exif
                fileinfo
                gd
                iconv
                intl
                mbstring
                pcntl
                pdo
                pdo_mysql
                pdo_sqlite
                simplexml
                sockets
                sqlite3
                tokenizer
                xmlreader
                xmlwriter
                zip
              ]);
            extraConfig = ''
              memory_limit = 512M
              upload_max_filesize = 64M
              post_max_size = 64M
            '';
          };

          composer = pkgs.phpPackages.composer.override { inherit php; };
        in
        {
          # mkShellNoCC dipakai agar tidak menarik toolchain C (gcc dkk) yang tidak dibutuhkan Laravel.
          # git & unzip memakai bawaan sistem (/usr/bin) agar tidak menarik dependency besar seperti python3.
          default = pkgs.mkShellNoCC {
            packages = [
              php
              composer
              pkgs.bun
              pkgs.sqlite
            ];

            shellHook = ''
              export COMPOSER_ALLOW_SUPERUSER=1

              if [ ! -f .env ] && [ -f .env.example ]; then
                cp .env.example .env
                echo "Created .env from .env.example (run 'php artisan key:generate' to set APP_KEY)"
              fi

              if [ ! -f database/database.sqlite ] && [ -d database ]; then
                touch database/database.sqlite
                echo "Created database/database.sqlite"
              fi

              echo "Akademik dev shell ready:"
              echo "  $(php -v | head -n 1)"
              echo "  $(composer --version 2>/dev/null)"
              echo "  Bun $(bun --version)"
            '';
          };
        }
      );
    };
}
