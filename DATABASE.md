# Base de datos — Calidad de Productos

Diagrama entidad-relación, tomado directo del esquema real de MySQL (no de los archivos de migración uno por uno, para evitar desincronizaciones).

```mermaid
erDiagram
    USERS }o--o{ ROLES : "tiene"
    USERS ||--o{ INSPECCIONES : "inspector (crea)"
    USERS ||--o{ REPORTES_INCIDENCIA : "crea"

    ZONAS ||--o{ MODULOS : "contiene"
    ZONAS ||--o{ INSPECCIONES : "nave (opcional)"
    MODULOS ||--o{ INSPECCIONES : "módulo (opcional)"

    INSPECCIONES ||--o{ INSPECCION_CHECKLIST_RESPUESTAS : "tiene"
    CHECKLIST_ITEMS ||--o{ INSPECCION_CHECKLIST_RESPUESTAS : "punto evaluado"
    INSPECCIONES ||--o{ INSPECCION_PRODUCTOS_IMPORTADOS : "tiene"
    INSPECCIONES ||--o{ INSPECCION_EMPLEADOS : "tiene"
    INSPECCIONES ||--o{ INSPECCION_ORGANOLEPTICOS : "tiene"

    REPORTES_INCIDENCIA ||--o| REPORTES_INCIDENCIA : "reporte relacionado (subsanación)"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        boolean google2fa_enabled
    }
    ROLES {
        bigint id PK
        string name "tecnico | administrador | inspector"
        string guard_name
    }
    PERMISSIONS {
        bigint id PK
        string name
    }
    ZONAS {
        bigint id PK
        string nombre "Volcán, Dolega, Cerro Punta, El Ejido"
    }
    MODULOS {
        bigint id PK
        bigint zona_id FK
        string nombre
        string arrendatario
        string cedula
        string administrador
        string celular_correo
        string actividad_local
    }
    CHECKLIST_ITEMS {
        bigint id PK
        string tipo_inspeccion "modulo | cuarto_frio | restaurante | ..."
        string seccion
        string codigo "1.1, 1.2, ..."
        string descripcion
        int orden
    }
    INSPECCIONES {
        bigint id PK
        string tipo
        string tipo_visita "primera | reinspeccion | operativo"
        bigint user_id FK "inspector"
        bigint zona_id FK "nullable"
        string zona_texto "nullable, para áreas abiertas"
        bigint modulo_id FK "nullable"
        date fecha
        string arrendatario
        string administrador
        string celular_correo
        string actividad_local
        string nombre_restaurante
        string tolda
        text observaciones
        string firma_arrendatario_nombre
        string firma_arrendatario_cedula
        longtext firma_arrendatario_base64
        string firma_representante_nombre
        longtext firma_representante_base64
        timestamp enviado_at
    }
    INSPECCION_CHECKLIST_RESPUESTAS {
        bigint id PK
        bigint inspeccion_id FK
        bigint checklist_item_id FK
        boolean conforme
        string observacion
    }
    INSPECCION_PRODUCTOS_IMPORTADOS {
        bigint id PK
        bigint inspeccion_id FK
        string item
        string empresa
        string pais_procedencia
        date fecha_cosecha
        date fecha_empaque
        date fecha_vencimiento
    }
    INSPECCION_EMPLEADOS {
        bigint id PK
        bigint inspeccion_id FK
        string nombre
        string cedula
        boolean carnet_manipulador_verde
        date fecha_vencimiento_carnet_verde
        boolean carnet_salud_blanco
        date fecha_vencimiento_carnet_blanco
    }
    INSPECCION_ORGANOLEPTICOS {
        bigint id PK
        bigint inspeccion_id FK
        string producto
        boolean olor_conforme
        boolean textura_conforme
        boolean color_conforme
        string no_conformidad
    }
    REPORTES_INCIDENCIA {
        bigint id PK
        string codigo UK
        int version
        date fecha_emision
        bigint user_id FK
        text acontecimiento
        text articulos_infringidos
        bigint reporte_relacionado_id FK "nullable, subsanación"
        string realizado_por
        string discutido_con
        string validado_por
        longtext firma_realizado_base64
        longtext firma_discutido_base64
        longtext firma_validado_base64
    }
```

## Notas

- `USERS` ↔ `ROLES` es muchos-a-muchos en realidad (tabla pivote `model_has_roles` de Spatie Permission), simplificado acá para legibilidad — cada usuario tiene un solo rol en la práctica actual del sistema.
- `zona_id` y `modulo_id` en `INSPECCIONES` son opcionales porque las inspecciones de tipo **Áreas Abiertas** usan `zona_texto` (texto libre) en vez de un catálogo.
- `REPORTES_INCIDENCIA.reporte_relacionado_id` se auto-referencia: una incidencia "subsanada" apunta a la incidencia original.
