<h1>{$titulo}</h1>
<ul>
{foreach name=encuestas item=encuesta key=key from=$encuestas }
	{if $encuesta.samples != "" }
		<li>{$encuesta.samples}</li>
	{/if}
{/foreach}
</ul>

<table>
	<tr>
		{foreach name=tituloencuesta from=$tituloencuesta item=titulo}
			<td><strong>{$titulo}</strong></td>	
		{/foreach}
	</tr>
	{foreach name=encuestas item=encuesta key=key from=$encuestas }
		<tr>
			{foreach name=tituloencuesta from=$tituloencuesta item=titulo}
				<td>{$encuesta.$titulo}</td>	
			{/foreach}
		</tr>
	{/foreach}
</table>