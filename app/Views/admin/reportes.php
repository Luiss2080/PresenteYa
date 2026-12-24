<?php

/**
 * Vista de Reportes de Administración
 * Sistema de Control de Asistencia
 */
?>

<div class="page-header">
    <h1><i class="fas fa-chart-bar"></i> Reportes de Asistencia</h1>
    <p class="subtitle">Marcaciones diarias por usuario</p>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-header">
        <h6><i class="fas fa-filter"></i> Filtros</h6>
    </div>
    <div class="card-body">
        <form method="GET" class="filter-form">
            <div class="row">
                <div class="col-md-3">
                    <label>Fecha Inicio</label>
                    <input type="date" name="fecha_inicio" class="form-control"
                        value="<?= htmlspecialchars($filtros['fecha_inicio'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="col-md-3">
                    <label>Fecha Fin</label>
                    <input type="date" name="fecha_fin" class="form-control"
                        value="<?= htmlspecialchars($filtros['fecha_fin'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="col-md-4">
                    <label>Usuario</label>
                    <select name="usuario" class="form-control">
                        <option value="">Todos</option>
                        <?php foreach ($usuarios as $u): ?>
                            <option value="<?= $u['id'] ?>" <?= $filtros['usuario'] == $u['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($u['numero_empleado'] . ' - ' . $u['nombres'] . ' ' . $u['apellidos']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary form-control">
                        <i class="fas fa-search"></i> Filtrar
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Datos del Reporte -->
<div class="card">
    <div class="card-header">
        <h6><i class="fas fa-table"></i> Datos del Reporte</h6>
        <span class="badge badge-info"><?= count($reporte_data) ?> registros</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Usuario</th>
                        <th>Puesto</th>
                        <th>Primera Entrada</th>
                        <th>Última Salida</th>
                        <th>Entradas</th>
                        <th>Salidas</th>
                        <th>Tardanzas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($reporte_data)): ?>
                        <?php foreach ($reporte_data as $registro): ?>
                            <tr>
                                <td><?= $registro['fecha'] ? date('d/m/Y', strtotime($registro['fecha'])) : '-' ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($registro['nombre_completo']) ?></strong><br>
                                    <small class="text-muted"><?= htmlspecialchars($registro['numero_empleado']) ?></small>
                                </td>
                                <td><?= htmlspecialchars($registro['puesto'] ?? '-') ?></td>
                                <td><?= $registro['primera_entrada'] ? date('H:i', strtotime($registro['primera_entrada'])) : '-' ?></td>
                                <td><?= $registro['ultima_salida'] ? date('H:i', strtotime($registro['ultima_salida'])) : '-' ?></td>
                                <td><?= (int) $registro['total_entradas'] ?></td>
                                <td><?= (int) $registro['total_salidas'] ?></td>
                                <td><?= (int) $registro['tardanzas'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                No hay registros de asistencia en este período
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
