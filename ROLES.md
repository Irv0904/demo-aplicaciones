# Roles del sistema — Calidad de Productos

Jerarquía: **Técnico** > **Administrador** > **Inspector**

```mermaid
flowchart TB
    classDef tecnico fill:#dbeafe,stroke:#2563eb,color:#1e3a8a,font-weight:bold
    classDef admin fill:#fef3c7,stroke:#d97706,color:#78350f,font-weight:bold
    classDef inspector fill:#e0e7ff,stroke:#4f46e5,color:#312e81,font-weight:bold
    classDef si fill:#dcfce7,stroke:#16a34a,color:#14532d
    classDef no fill:#fee2e2,stroke:#dc2626,color:#7f1d1d

    T["Técnico<br/>(rol más alto)"]:::tecnico
    A["Administrador"]:::admin
    I["Inspector"]:::inspector

    T --> A --> I

    T --> TSI1["✅ Ve TODAS las inspecciones e incidencias"]:::si
    T --> TSI2["✅ Gestiona Catálogos (zonas, módulos)"]:::si
    T --> TSI3["✅ Gestiona Usuarios y Roles"]:::si
    T --> TSI4["✅ Ve Reportes"]:::si
    T --> TSI5["✅ Crea inspecciones/incidencias, exporta PDF"]:::si

    A --> ASI1["✅ Ve TODAS las inspecciones e incidencias"]:::si
    A --> ASI2["✅ Gestiona Catálogos (zonas, módulos)"]:::si
    A --> ASI3["✅ Ve Reportes"]:::si
    A --> ASI4["✅ Crea inspecciones/incidencias, exporta PDF"]:::si
    A --> ANO1["❌ NO gestiona Usuarios"]:::no

    I --> ISI1["✅ Crea inspecciones/incidencias, exporta PDF"]:::si
    I --> INO1["❌ Solo ve SUS PROPIAS inspecciones/incidencias"]:::no
    I --> INO2["❌ NO ve Reportes"]:::no
    I --> INO3["❌ NO ve Catálogos"]:::no
    I --> INO4["❌ NO ve Usuarios"]:::no
```

## Diagrama individual — Técnico

```mermaid
flowchart TD
    classDef rol fill:#dbeafe,stroke:#2563eb,color:#1e3a8a,font-weight:bold
    classDef si fill:#dcfce7,stroke:#16a34a,color:#14532d
    classDef no fill:#fee2e2,stroke:#dc2626,color:#7f1d1d

    R["Técnico"]:::rol
    R --> P1["✅ Ve TODAS las inspecciones e incidencias"]:::si
    R --> P2["✅ Crea inspecciones / incidencias"]:::si
    R --> P3["✅ Exporta PDF"]:::si
    R --> P4["✅ Gestiona Catálogos (zonas, módulos)"]:::si
    R --> P5["✅ Ve Reportes"]:::si
    R --> P6["✅ Gestiona Usuarios y Roles"]:::si
```

## Diagrama individual — Administrador

```mermaid
flowchart TD
    classDef rol fill:#fef3c7,stroke:#d97706,color:#78350f,font-weight:bold
    classDef si fill:#dcfce7,stroke:#16a34a,color:#14532d
    classDef no fill:#fee2e2,stroke:#dc2626,color:#7f1d1d

    R["Administrador"]:::rol
    R --> P1["✅ Ve TODAS las inspecciones e incidencias"]:::si
    R --> P2["✅ Crea inspecciones / incidencias"]:::si
    R --> P3["✅ Exporta PDF"]:::si
    R --> P4["✅ Gestiona Catálogos (zonas, módulos)"]:::si
    R --> P5["✅ Ve Reportes"]:::si
    R --> P6["❌ NO gestiona Usuarios ni Roles"]:::no
```

## Diagrama individual — Inspector

```mermaid
flowchart TD
    classDef rol fill:#e0e7ff,stroke:#4f46e5,color:#312e81,font-weight:bold
    classDef si fill:#dcfce7,stroke:#16a34a,color:#14532d
    classDef no fill:#fee2e2,stroke:#dc2626,color:#7f1d1d

    R["Inspector"]:::rol
    R --> P1["✅ Crea inspecciones / incidencias"]:::si
    R --> P2["✅ Exporta PDF"]:::si
    R --> P3["❌ Solo ve SUS PROPIAS inspecciones/incidencias"]:::no
    R --> P4["❌ NO ve Reportes"]:::no
    R --> P5["❌ NO gestiona Catálogos"]:::no
    R --> P6["❌ NO gestiona Usuarios"]:::no
```

## Resumen en tabla

| Puede... | Técnico | Administrador | Inspector |
|---|:---:|:---:|:---:|
| Crear inspecciones / incidencias | ✅ | ✅ | ✅ |
| Exportar PDF | ✅ | ✅ | ✅ |
| Ver **todas** las inspecciones/incidencias (no solo las propias) | ✅ | ✅ | ❌ |
| Ver Reportes | ✅ | ✅ | ❌ |
| Gestionar Catálogos (zonas, módulos) | ✅ | ✅ | ❌ |
| Gestionar Usuarios y Roles | ✅ | ❌ | ❌ |

## Usuarios de prueba

| Rol | Email | Contraseña |
|---|---|---|
| Técnico | `admin@mercapanama.test` | `password` |
| Administrador | `administrador@mercapanama.test` | `password` |
| Inspector | `inspector@mercapanama.test` | `password` |
