<?php

namespace Envelope\templates;

interface TemplateRenderer
{
    public function render(string $template, array $context = []): string;
}
