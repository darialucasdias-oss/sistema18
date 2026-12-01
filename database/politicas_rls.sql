-- SISTEMA 18 · Políticas de acceso (RLS) para que la aplicación pueda leer y escribir.
-- Úsalo SOLO si la pantalla «Diagnóstico» indica que Supabase bloquea la tabla
-- (error de row-level security) o devuelve 0 filas aunque el usuario exista.
--
-- ADVERTENCIA: estas políticas dan acceso completo a quien tenga la clave pública
-- (la app no usa inicio de sesión). Sirven para desarrollo y pruebas; antes de
-- producción conviene restringirlas.
-- Es idempotente: puedes ejecutarlo varias veces.

do $$
declare
    t text;
begin
    for t in
        select tablename from pg_tables
        where schemaname = 'public'
          and (tablename = 'tbl_18_usuarios'
               or tablename ~ '^tbl_18_m[0-9]+_(base|config)$'
               or tablename ~ '^rel_18_m[0-9]+_entidad$'
               or tablename = 'tbl_18_m17_pdf_log')
    loop
        execute format('alter table public.%I enable row level security', t);
        execute format('drop policy if exists sistema18_acceso on public.%I', t);
        execute format(
            'create policy sistema18_acceso on public.%I for all to anon, authenticated using (true) with check (true)', t);
    end loop;
end $$;

notify pgrst, 'reload schema';
