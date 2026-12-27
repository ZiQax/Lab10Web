<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [], $value = "", $required = false)
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date"];
        if (!in_array($type, $allowed, true)) $type = "text";
        $this->fields[] = compact("name", "label", "type", "options", "value", "required");
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST"><table>';
        foreach ($this->fields as $f) {
            $name = $this->e($f["name"]);
            $value = $f["value"];
            $req = $f["required"] ? " required" : "";
            echo '<tr><td><label>' . $this->e($f["label"]) . '</label></td><td>';
            switch ($f["type"]) {
                case "textarea":
                    echo "<textarea name=\"$name\" rows=\"4\"$req>" . $this->e($value) . "</textarea>";
                    break;
                case "select":
                    echo "<select name=\"$name\"$req>";
                    foreach ($f["options"] as $v => $label) {
                        $sel = ((string)$v === (string)$value) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . "\"$sel>" . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case "radio":
                case "checkbox":
                    $field = $f["type"] === "checkbox" ? $name . "[]" : $name;
                    foreach ($f["options"] as $v => $label) {
                        $chk = in_array((string)$v, (array)$value, true) ? " checked" : "";
                        $r = $f["type"] === "radio" ? $req : "";
                        echo "<label><input type=\"{$f['type']}\" name=\"$field\" value=\""
                            . $this->e($v) . "\"$chk$r> " . $this->e($label) . '</label> ';
                    }
                    break;
                case "password":
                    echo "<input type=\"password\" name=\"$name\"$req>";
                    break;
                default:
                    echo "<input type=\"{$f['type']}\" name=\"$name\" value=\"" . $this->e($value) . "\"$req>";
            }
            echo '</td></tr>';
        }
        echo '<tr><td colspan="2"><button type="submit">' . $this->e($this->submit) . '</button></td></tr></table></form>';
    }
}
