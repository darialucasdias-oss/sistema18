-- SISTEMA 18 · Esquema complementario para Supabase (PostgreSQL)
-- Idempotente: NO borra ni modifica tablas existentes; sólo crea lo que falta.
--
-- Ya existen en tu base: tbl_18_m{1..20}_base, tbl_18_m1_config, tbl_18_usuarios y tbl_18_m17_pdf_log.
-- Este script crea lo que falta para que cada módulo n tenga sus tres tablas:
--   tbl_18_m{n}_config   (id, parametro, valor, version)            → m2..m20 (m1 ya existe)
--   rel_18_m{n}_entidad  (id, m{n}_id, usuario_id, fecha_asignacion, estado)  → m1..m20
-- usuario_id apunta a tbl_18_usuarios.

do $$
declare
    n int;
begin
    for n in 1..20 loop
        execute format($f$
            create table if not exists public.tbl_18_m%1$s_config (
                id bigint generated always as identity primary key,
                parametro varchar not null,
                valor text,
                version varchar default '1.0'
            )$f$, n);

        execute format($f$
            create table if not exists public.rel_18_m%1$s_entidad (
                id bigint generated always as identity primary key,
                m%1$s_id bigint not null references public.tbl_18_m%1$s_base(id) on delete cascade,
                usuario_id bigint not null references public.tbl_18_usuarios(id) on delete restrict,
                fecha_asignacion date not null default current_date,
                estado text not null default 'activo'
            )$f$, n);
    end loop;
end $$;

-- Hace visibles las tablas nuevas a la API REST
notify pgrst, 'reload schema';

-- NOTA DE SEGURIDAD: la app usa la clave pública (anon) sin inicio de sesión.
-- Para producción activa RLS (alter table ... enable row level security) y define políticas.
