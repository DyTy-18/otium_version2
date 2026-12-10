<?php

/*
|--------------------------------------------------------------------------
| Catálogo de servicios
|--------------------------------------------------------------------------
| Fuente única de los servicios que se listan en el homepage, en el
| catálogo de /servicios y en el footer (Brief Web Otium 2026, sección 4).
| El orden de este arreglo es el orden en que se muestran.
|
| 'name' y 'desc' son claves de traducción en español: se pasan por __()
| al renderizar.
*/

return [
    ['route' => 'services.outsourcing',           'icon' => 'outsourcing-contable', 'name' => 'Outsourcing contable digital',        'desc' => 'Equipo contable externo con gestión tributaria incluida y documentación en SharePoint.'],
    ['route' => 'services.gestion-tributaria',    'icon' => 'gestion-tributaria',   'name' => 'Gestión tributaria',                  'desc' => 'Cumplimiento fiscal con revisión previa, control de RCV y soporte técnico continuo.'],
    ['route' => 'services.quickbooks',            'icon' => 'quickbooks',           'name' => 'QuickBooks + Contabilidad',           'desc' => 'Llevamos o supervisamos su contabilidad directamente en QuickBooks, conectada con el cumplimiento tributario en Bolivia.'],
    ['route' => 'services.outsourcing-laboral',   'icon' => 'outsourcing-laboral',  'name' => 'Administración laboral',              'desc' => 'Planillas, trámites laborales y respaldo digital mensual para empresas en Bolivia.'],
    ['route' => 'services.audit',                 'icon' => 'auditoria',            'name' => 'Auditoría y revisión financiera',     'desc' => 'Dictamen formal ante el CAUB. Revisión técnica e independiente para decisiones con respaldo.'],
    ['route' => 'services.consultoria',           'icon' => 'consultoria',          'name' => 'Consultoría empresarial',             'desc' => 'Diagnóstico financiero, modelos de decisión y acompañamiento gerencial.'],
    ['route' => 'services.sharepoint-documental', 'icon' => 'sharepoint',           'name' => 'Gestión documental en SharePoint',    'desc' => 'Sistema documental con criterio empresarial dentro de Microsoft 365.'],
    ['route' => 'services.revaluo-activos',       'icon' => 'revaluo',              'name' => 'Revalúo y gestión de activos fijos',  'desc' => 'Inventario físico, etiquetado QR, revalúo técnico y base patrimonial digital.'],
    ['route' => 'services.constitucion-empresas', 'icon' => 'constitucion',         'name' => 'Constitución de empresas en Bolivia', 'desc' => 'SEPREC · NIT · Facturación electrónica · Documentación desde el primer día.'],
    ['route' => 'services.consultorio',           'icon' => 'consultorio',          'name' => 'Consultorio Otium',                   'desc' => 'Una consulta con un especialista sobre un problema puntual, con orientación en la reunión e informe escrito.', 'new' => true],
    ['route' => 'services.advisory',              'icon' => 'advisory',             'name' => 'Otium Advisory',                      'desc' => 'Inteligencia de mercado y búsqueda de socios y proveedores para empresas extranjeras que evalúan Bolivia.', 'new' => true],
    ['route' => 'services.global-professionals',  'icon' => 'profesionales',        'name' => 'Otium Global Professionals',          'desc' => 'Inscripción, facturación e impuestos para profesionales independientes, freelancers y trabajadores remotos en Bolivia.', 'new' => true],
];
