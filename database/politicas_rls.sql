-- SISTEMA 18 · Cierra el acceso directo de anon/authenticated a las tablas.
-- La aplicación PHP accede desde el servidor con SUPABASE_SECRET_KEY.
-- No configures esa clave en el navegador ni la subas al repositorio.
-- Idempotente: activa RLS y elimina la política abierta conocida de la app.

do $$
declare
    t record;
begin
    for t in
        select tablename from pg_tables
        where schemaname = 'public'
          and (tablename = 'tbl_18_usuarios'
               or tablename ~ '^tbl_18_m[0-9]+_(base|config)$'
               or tablename ~ '^rel_18_m[0-9]+_entidad$'
               or tablename = 'tbl_18_m17_pdf_log')
    loop
        execute format('alter table public.%I enable row level security', t.tablename);

        execute format('drop policy if exists sistema18_acceso on public.%I', t.tablename);
    end loop;
end $$;

notify pgrst, 'reload schema';
