IMPORTANTE: Arrancar XAMPP y El servidor y la BDD

La URL base está en `config/parameters.php`. Si usas XAMPP, cámbiala a `http://localhost/Proyecto_Lenaul/`.


## Ruta de acceso a carpeta del proyecto
"C:\xampp\htdocs\Proyecto_Lenaul"

URL de las vistas
URL para cargar la home
http://localhost/Proyecto_Lenaul/?controller=Home&action=Home

URL para cargar la vista de Admin
http://localhost/Proyecto_Lenaul/?controller=admin


## Estructura

| Carpeta / archivo | Rol |
|-------------------|-----|
| `index.php` | Front controller (router) |
| `controllers/` | Controladores |
| `css/` | Estilos CSS | 
| `models/` | Entidades + DAO |
| `views/` | Vistas + layout |
| `config/` | Parámetros y conexión BD |
| `sql/` | Scripts de base de datos |
| `JS/` | Vistas del panel de administracion en JavaScript |

## Ususario admin de pruebas:
'Administrador'
'admin@lenault.test'
'Admin1234!'

## base de datos:
Tabla Categorias 
1 entrantes
2 primeros
3 segundos
4 postres
5 bebidas

## merge de desarrollo a main
1 Hacer commit de todos los cambios en desarrollo
2 Cambiar a la rama main
    git checkout main
3 Actualizar la rama main
    git pull origin main
4 Fusionar desarrollo y main
    git merge desarrollo
5 Subir los cambios al github del main
    git push origin main
6 Volver a la rama desarrollo 
    git checkout desarrollo


## sesion storage y local storage
 se necesita utilizar como minimo 2 veces 
 El sesion storage : guarda mientras este la sesion activa
 El local storage : guarda las preferencias en local y no se borra al cerrar la web.
 LocalStorage: guarda el carrito.
 SesionStorage: Guarda los filtros del panel de admin.

## Vista del panel de usuario o administracion segun perfil.
    condiciones de las vistas en el navbar

## INFINITYFREE
    ## URL publica.
    www.lenault.wuaze.com

    ## Notas.
    He tenido que corregir casi todas las rutas de los Controllers y cambiar las primeras letras   de los nombres a mayuscula por la configuracion del servidor.

    ## BASE DE DATOS
        Crear una en el servidor y exportar la del docker y configurar el config/dataBase.php con las credenciales de la base de datos creada en el servidor.

            multiples fallos y seguimos corrigiendo.

