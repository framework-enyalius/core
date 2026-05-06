<form
	role="form"
	class="form-horizontal"
	id="formPrincipal"
	method="post"
	action="{$action}"
	enctype="multipart/form-data"
	{if isset($target)}{$target}{/if}
>
	<fieldset id="agrupador">
		<a
			href="#inicioFormulario"
			id="inicioFormulario"
			class="hidden"
		>
			Inicio do formulário
		</a>
		<input
			type="hidden"
			name="csrf_token"
			value="{$CSRF_TOKEN}"
>