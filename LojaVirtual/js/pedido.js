let itens=[];

function adicionarProduto(){
 const s=document.getElementById("produto");
 const q=parseInt(document.getElementById("quantidade").value);
 if(!s.value || q<=0){ alert("Selecione um produto e informe uma quantidade válida."); return; }
 const e=itens.find(i=>i.id_produto==s.value);
 if(e) e.quantidade+=q;
 else itens.push({id_produto:s.value,nome:s.options[s.selectedIndex].text,quantidade:q,valor_unitario:parseFloat(s.options[s.selectedIndex].dataset.preco)});
 atualizarTabela();
}

function removerProduto(id){ itens=itens.filter(i=>i.id_produto!=id); atualizarTabela(); }

function atualizarTabela(){
 const t=document.getElementById("tabelaItens");
 t.innerHTML="<tr><th>Produto</th><th>Quantidade</th><th>Preço</th><th>Ação</th></tr>";
 itens.forEach(i=>{
  const r=t.insertRow();
  r.insertCell().textContent=i.nome;
  r.insertCell().textContent=i.quantidade;
  r.insertCell().textContent="R$ "+i.valor_unitario.toFixed(2);
  r.insertCell().innerHTML=`<button type="button" onclick="removerProduto(${i.id_produto})">Remover</button>`;
 });
}

function prepararItens(){
 if(itens.length===0){ alert("Adicione pelo menos um produto."); return false; }
 document.getElementById("itens").value=JSON.stringify(itens);
 return true;
}
