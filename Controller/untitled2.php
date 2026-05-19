$email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
      if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
         if (preg_match("[a-zA-ZÀ-ÖØ-öø-ÿ]+.?(( |-)[a-zA-ZÀ-ÖØ- öø-ÿ]+.?)*", $_POST["nombre"])) {
          if (preg_match("[a-zA-Z1-9À-ÖØ-öø-ÿ]+.?(( |-)[a-zA-Z1-9À-ÖØ-öø-ÿ]+.?)*", $_POST["ape"])) {
            if (preg_match("/^[9|8|6|7][0-9]{10}$/", $_POST["telefono"])) {
               $valores = explode('-', $_POST["nacimiento"]);
               if(count($valores) == 3 & checkdate($valores[1], $valores[0], $valores[2])){




               }
               else{
                echo '<script>window.location="ErrorNacimiento";</script>'; 
               }

            }
            else{
                echo '<script>window.location="ErrorTelefono";</script>'; 
            }
             
          }
          else{
            echo '<script>window.location="ErrorApellidos";</script>';
          }
            
         }
         else{
          echo '<script>window.location="ErrorNombre";</script>';
         }
          }
      }
      else{
        echo '<script>window.location="ErrorEmail";</script>';
      }   