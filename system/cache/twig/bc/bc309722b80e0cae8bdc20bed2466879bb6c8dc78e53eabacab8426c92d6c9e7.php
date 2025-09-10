<?php

/* mail.password_changed.html.twig */
class __TwigTemplate_f8101f81de2ef3c8c3710b0245d193f6414f3adb06b0e7206f17b186e87924f1 extends Twig_Template
{
    public function __construct(Twig_Environment $env)
    {
        parent::__construct($env);

        $this->parent = false;

        $this->blocks = array(
        );
    }

    protected function doDisplay(array $context, array $blocks = array())
    {
        // line 1
        echo "<h3>Password to account changed!</h3>
<p>You or someone else changed password to your account on server <a href=\"";
        // line 2
        echo twig_escape_filter($this->env, twig_constant("BASE_URL"), "html", null, true);
        echo "\"><b>";
        echo twig_escape_filter($this->env, $this->getAttribute($this->getAttribute(($context["config"] ?? null), "lua", array()), "serverName", array()), "html", null, true);
        echo "</b></a>.</p>
<p>New password: <b>";
        // line 3
        echo twig_escape_filter($this->env, ($context["new_password"] ?? null), "html", null, true);
        echo "</b></p>'";
    }

    public function getTemplateName()
    {
        return "mail.password_changed.html.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  28 => 3,  22 => 2,  19 => 1,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Twig_Source("", "mail.password_changed.html.twig", "C:\\Users\\Casa\\Desktop\\Tibia\\Xampp\\htdocs\\system\\templates\\mail.password_changed.html.twig");
    }
}
