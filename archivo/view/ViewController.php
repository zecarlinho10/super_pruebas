<?php

class ViewController
{
    /* Imprime en pantalla una lista con los valores*/
    static function echoToList($fields, $rs, $eliminar = true)
    {
        echo '<div class="table-responsive">';
        echo '<table class="table table-striped"><thead><tr>';
        foreach ($fields as $label => $tableName) {
            echo "<th>$label</th>";
        }
        echo '</tr></thead> <tbody>';
        while (!$rs->EOF) {
            echo '<tr>';
            foreach ($fields as $label => $tableName) {
                if (!$tableName) {
                    echo "<td><a class='btn btn-primary' href='?id=" . $rs->fields['ID'] . "'><i class='fa fa-pencil-square' aria-hidden='true'></i>Modificar</a>";
                    if ($eliminar) {
                        echo "<a class='btn btn-danger' href='?id=" . $rs->fields['ID'] . "&eliminar=" . substr(md5($rs->fields['ID']), 7, 5) . "'><i class='fa fa-trash' aria-hidden='true'></i>Eliminar</a>";
                    }
                    echo "</td>";
                } else {
                    if (is_array($tableName)) {
                        echo "<td>" . $rs->fields[$tableName['nombre']] . " <a class='btn btn-primary' href='" . $tableName['especial'] . $rs->fields['ID'] . "'><i class='fa fa-pencil-square' aria-hidden='true'></i></a></td>";
                    } else {
                        echo "<td>" . $rs->fields[$tableName] . "</td>";
                    }
                }
            }
            echo '</tr>';
            $rs->MoveNext();
        }
        echo '</tbody></table>';
        echo '</div>';
    }
    static function echoCheckboxList($name, $rs)
    {
        while (!$rs->EOF) {
            echo "<div class='checkbox'>";
            echo "<label>" . $rs->fields['DEPE_CODI'] . ' - ' . $rs->fields['DEPE_NOMB'];
            if (!is_null($rs->fields['EDIFICIO_ID'])) {
                echo '<input type="checkbox" checked  name="' . $name . '" value="' . $rs->fields['DEPE_NOMB'] . ' - ' . $rs->fields['DEPE_CODI'] . '">';
            } else {
                echo '<input type="checkbox" name="' . $name . '" value="' . $rs->fields['DEPE_CODI'] . '">';
            }
            echo '</label></div>';
            $rs->MoveNext();
        }
    }
    static function echoSelectList($name, $rs)
    {
        echo '<select id="' . $name . '" name="' . $name . '[]" multiple="multiple">';
        while (!$rs->EOF) {
            if (!is_null($rs->fields['EDIFICIO_ID'])) {
                echo '<option selected value="' . $rs->fields['DEPE_CODI'] . '">' . $rs->fields['DEPE_CODI'] . ' - ' . $rs->fields['DEPE_NOMB'] . '</option>';
            } else {
                echo '<option  value="' . $rs->fields['DEPE_CODI'] . '">' . $rs->fields['DEPE_CODI'] . ' - ' . $rs->fields['DEPE_NOMB'] . '</option>';
            }
            $rs->MoveNext();
        }
        echo '</select>';
    }
}
