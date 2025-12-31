
                   
            
				  
				  
				  
				  <?php  	if(!empty($menu317))
									   {
										   
										
							
										foreach($menu317 as $menu)
										{
											   echo " <tr>";
										
											
								 ?>  
					<!--tr>								 
				   <td>
					 <?=$menu['name'];?>
				
					
					</td>
					<td></td>
					<td></td>
					<td></td>
					<td></td>
					</tr-->
					<?php foreach($menu['sub_menu'] as $sub_menu)
										{
							$permission=view_authmenu($userId,$menu['id'],$sub_menu['id']) ;				
								// pre($permission);		
						echo " <tr>";					
								 ?>   
					   	 <td><?=$menu['name'];?></td>
						<td>
							<?php if(isset($permission[0]['id'])){
								echo '<input type="hidden"  name="'.$menu["id"].'['.$sub_menu["id"].'][id]" value="'.$permission[0]["id"].'" >';} 
								?>
							<!--a href="<?php echo base_url(); ?><?=$sub_menu['url']?>"--><?=$sub_menu['name']?><!--/a-->
						</td>
						<td>
							<input type="checkbox" class="case case-add" name="<?=$menu['id'];?>[<?=$sub_menu['id'];?>][add]"  <?php if(!empty($permission)){ if($permission[0]['add']==1){ echo 'checked="checked"';}}  ?>>
						</td>
						<td>
							<input type="checkbox" class="case case-edit" name="<?=$menu['id'];?>[<?=$sub_menu['id'];?>][edit]"  <?php  if(!empty($permission)){ if($permission[0]['edit']==1){ echo 'checked="checked"';}else{} } ?>>
						</td>	
						<td>
							<input type="checkbox" class="case case-delete" name="<?=$menu['id'];?>[<?=$sub_menu['id'];?>][delete]"  <?php  if(!empty($permission)){ if($permission[0]['delete']==1){ echo 'checked="checked"';}else{} } ?>>
						</td>	
						<td>
							<input type="checkbox" class="case case-view" name="<?=$menu['id'];?>[<?=$sub_menu['id'];?>][view]"  <?php  if(!empty($permission)){ if($permission[0]['view']==1){ echo 'checked="checked"';} else{} } ?>>
						</td>
						
							<?php 	echo " </tr>"; }   ?>
				
				<?php   } }  ?>
				<input type="hidden"  name="userId" value="<?=$userId?>"/>
				
				
				      
