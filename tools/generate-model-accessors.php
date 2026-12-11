<?php

/**
 * Adds getters, setters and isInitialized() to the models Jane generates.
 *
 * Jane 8 generates models with public typed properties only. The SDK has always exposed
 * getXxx(), setXxx() and isInitialized() on its models, so this restores them on top of
 * the public properties:
 * - a getter of a nullable property returns NULL while the property is unset, as before;
 * - a setter assigns the property and returns the model for chaining;
 * - isInitialized() tells whether a property holds a value, set or denormalized. A property
 *   with a schema default counts as initialized.
 *
 * Usage: php tools/generate-model-accessors.php src/Api/Model
 */

use PhpParser\Comment\Doc;
use PhpParser\Node;
use PhpParser\NodeFinder;
use PhpParser\ParserFactory;
use PhpParser\PrettyPrinter\Standard;

require __DIR__ . '/../vendor/autoload.php';

$directory = $argv[1] ?? null;
if ($directory === null || ! is_dir($directory)) {
    fwrite(STDERR, "Usage: php {$argv[0]} <model directory>\n");
    exit(2);
}

$parser = (new ParserFactory())->createForHostVersion();
$finder = new NodeFinder();
$printer = new Standard();
$reserved = ['isInitialized'];
$count = 0;

foreach (glob(rtrim($directory, '/') . '/*.php') as $file) {
    $code = file_get_contents($file);
    $class = $finder->findFirstInstanceOf($parser->parse($code), Node\Stmt\Class_::class);
    if ($class === null) {
        continue;
    }

    $existing = array_map(fn (Node\Stmt\ClassMethod $method) => $method->name->toString(), $class->getMethods());
    if (in_array('isInitialized', $existing, true)) {
        fwrite(STDERR, "$file already has accessors\n");
        exit(1);
    }

    $methods = [
        "    public function isInitialized(string \$property): bool\n"
        . "    {\n"
        . "        return array_key_exists(\$property, get_object_vars(\$this));\n"
        . "    }",
    ];
    foreach ($class->getProperties() as $property) {
        if ( ! $property->isPublic() || $property->isStatic() || $property->type === null) {
            continue;
        }
        foreach ($property->props as $prop) {
            $name = $prop->name->toString();
            $getter = 'get' . ucfirst($name);
            $setter = 'set' . ucfirst($name);
            foreach ([$getter, $setter] as $method) {
                if (in_array($method, $existing, true) || in_array($method, $reserved, true)) {
                    fwrite(STDERR, "$file: generated method $method() collides with an existing method\n");
                    exit(1);
                }
            }
            $type = $printer->prettyPrint([$property->type]);
            $nullable = $property->type instanceof Node\NullableType
                || ($property->type instanceof Node\UnionType && in_array('null', array_map(fn ($t) => strtolower($printer->prettyPrint([$t])), $property->type->types), true))
                || in_array(strtolower($type), ['mixed', 'null'], true);
            [$description, $varType] = describe($property->getDocComment());

            $methods[] = docBlock($description, ["@return $varType"])
                . "    public function $getter(): $type\n"
                . "    {\n"
                . ($nullable ? "        return \$this->$name ?? null;\n" : "        return \$this->$name;\n")
                . "    }";
            $methods[] = docBlock($description, ["@param $varType \$$name", '', '@return self'])
                . "    public function $setter($type \$$name): self\n"
                . "    {\n"
                . "        \$this->$name = \$$name;\n"
                . "        return \$this;\n"
                . "    }";
            $count++;
        }
    }

    $end = strrpos($code, '}');
    file_put_contents($file, rtrim(substr($code, 0, $end)) . "\n" . implode("\n", $methods) . "\n}" . substr($code, $end + 1));
}

fwrite(STDOUT, "Added accessors for $count model properties\n");

/**
 * @return array{list<string>, string} the description lines and the @var type of a property docblock
 */
function describe(?Doc $doc): array
{
    if ($doc === null) {
        return [[], 'mixed'];
    }
    $description = [];
    $varType = 'mixed';
    foreach (explode("\n", $doc->getText()) as $line) {
        $line = preg_replace('/^\s*(\/\*\*|\*\/|\*)\s?/', '', rtrim($line));
        if (preg_match('/^@var\s+(\S+)/', $line, $matches)) {
            $varType = $matches[1];
        } elseif ( ! str_starts_with($line, '@')) {
            $description[] = $line;
        }
    }
    while ($description && trim(end($description)) === '') {
        array_pop($description);
    }
    while ($description && trim($description[0]) === '') {
        array_shift($description);
    }

    return [$description, $varType];
}

/**
 * @param list<string> $description
 * @param list<string> $tags
 */
function docBlock(array $description, array $tags): string
{
    $lines = $description ? [...$description, '', ...$tags] : $tags;

    return "    /**\n" . implode('', array_map(fn ($line) => rtrim("     * $line") . "\n", $lines)) . "     */\n";
}
