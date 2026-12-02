# Configuración de Google OAuth

La aplicación utiliza **Google OAuth 2.0** para permitir el inicio y registro de sesión mediante una cuenta de Google.

## 1. Crear un proyecto en Google Cloud

1. Accede a https://console.cloud.google.com/
2. Crea un nuevo proyecto.
3. En **Google Auth Platform**, configura la pantalla de consentimiento OAuth.
4. Crea un cliente OAuth 2.0 de tipo **Aplicación web**.

---

## 2. Configurar las URI autorizadas

### Orígenes JavaScript autorizados

Para desarrollo local:

```text
http://127.0.0.1:8000
http://localhost:8000
```

### URI de redireccionamiento autorizadas

Para desarrollo local:

```text
http://127.0.0.1:8000/auth/google/callback
http://localhost:8000/auth/google/callback
```

> **Importante:** Si la aplicación se despliega en un servidor (por ejemplo, Hostinger), será necesario agregar la URL del dominio correspondiente como origen y URI de redireccionamiento autorizados.

---

## 3. Configurar las variables de entorno

Después de crear las credenciales OAuth, copia el **Client ID** y el **Client Secret** en el archivo `.env`.

```env
GOOGLE_CLIENT_ID=TU_CLIENT_ID
GOOGLE_CLIENT_SECRET=TU_CLIENT_SECRET
GOOGLE_REDIRECT_URI=http://127.0.0.1:8000/auth/google/callback
```

---

## 4. Limpiar la configuración

Después de modificar el archivo `.env`, ejecutar:

```bash
php artisan optimize:clear
```

---

## 5. Instalar dependencias

Si el proyecto fue clonado por primera vez, instalar las dependencias con:

```bash
composer install
```

---

## 6. Ejecutar migraciones

```bash
php artisan migrate
```

---

## 7. Ejecutar el servidor

```bash
php artisan serve
```

La aplicación estará disponible en:

```text
http://127.0.0.1:8000
```

---

## Notas

- Nunca subir el archivo `.env` al repositorio.
- Nunca compartir el **Client Secret**.
- Cada desarrollador debe crear o utilizar sus propias credenciales de Google OAuth.
- Si cambian las URLs del proyecto, también deberán actualizarse en la consola de Google Cloud.